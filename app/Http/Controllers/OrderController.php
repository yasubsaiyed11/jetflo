<?php
namespace App\Http\Controllers;
use App\Models\{ActivityLog, Asset, Enquiry, Order};
use App\Support\Perms;
use App\Support\Mailer;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    private function own(Request $r, Order $o): Order
    {
        abort_unless($o->user_id === $r->user()->id || $r->user()->isAdmin(), 403);
        return $o->load(['items', 'user']);
    }

    public function show(Request $r, Order $order) { return view('account.order', ['o' => $this->own($r, $order), 'gateway' => (bool) config('jetflo.razorpay_key')]); }

    public function receipt(Request $r, Order $order)
    {
        $o = $this->own($r, $order); abort_unless($o->payment_status === 'Paid', 404);
        return view('account.receipt', compact('o'));
    }

    /** Step 1 of Razorpay: create a gateway order for the amount stored in OUR database. */
    public function pay(Request $r, Order $order)
    {
        $o = $this->own($r, $order);
        if ($o->payment_status === 'Paid') return response()->json(['message' => 'Already paid.'], 422);
        if (!config('jetflo.razorpay_key') || !config('jetflo.razorpay_secret'))
            return response()->json(['message' => 'Online payment is not configured yet. Set RAZORPAY_KEY and RAZORPAY_SECRET in .env, or choose bank transfer.'], 422);
        try {
            $res = Http::withBasicAuth(config('jetflo.razorpay_key'), config('jetflo.razorpay_secret'))
                ->timeout(20)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => $o->total * 100,
                    'currency' => 'INR',
                    'receipt' => $o->number,
                ]);
        } catch (ConnectionException $e) {
            Log::warning('Unable to connect to Razorpay while creating an order.', ['exception' => $e->getMessage()]);
            return response()->json(['message' => 'Could not connect to Razorpay. Check the server internet/DNS connection and try again.'], 503);
        }
        if (!$res->ok()) {
            $errorCode = $res->json('error.code');
            $errorDescription = $res->json('error.description');
            Log::warning('Razorpay rejected an order creation request.', [
                'status' => $res->status(),
                'code' => $errorCode,
                'description' => $errorDescription,
            ]);
            $message = $res->status() === 401
                ? 'Razorpay rejected the configured credentials. Set the matching test-mode Key ID and Key Secret in .env, then clear Laravel config.'
                : 'Razorpay could not create the payment order. Check the Laravel log for the provider error and try again.';
            return response()->json(['message' => $message], 502);
        }
        $o->update(['payment_ref' => $res['id']]);
        return response()->json(['key' => config('jetflo.razorpay_key'), 'amount' => $o->total * 100, 'order_id' => $res['id'], 'name' => $o->user->name, 'email' => $o->user->email, 'contact' => $o->user->phone]);
    }

    /** Step 2: verify the gateway signature, then mark paid and email the receipt. */
    public function verify(Request $r, Order $order)
    {
        $o = $this->own($r, $order);
        $d = $r->validate(['razorpay_payment_id' => 'required', 'razorpay_order_id' => 'required', 'razorpay_signature' => 'required']);
        $expected = hash_hmac('sha256', $d['razorpay_order_id'] . '|' . $d['razorpay_payment_id'], (string) config('jetflo.razorpay_secret'));
        if (!hash_equals($expected, $d['razorpay_signature']) || $o->payment_ref !== $d['razorpay_order_id']) return response()->json(['message' => 'Signature mismatch.'], 422);
        $o->markPaid($d['razorpay_payment_id']);
        return response()->json(['ok' => true]);
    }

    /** Super Admin / permitted Limited Admin: tag a paid order's items as delivered and create the customer's tracked valve records. */
    public function deliverValves(Request $r, Order $order)
    {
        abort_unless(Perms::canManageValves($r->user()), 403, "You don't have permission to manage customer valves.");
        abort_unless($order->payment_status === 'Paid', 422, 'Payment must be confirmed as Paid before valves can be marked delivered.');
        $order->load('items.product');
        $made = 0;
        foreach ($order->items as $item) {
            if (Asset::where('order_item_id', $item->id)->exists()) continue; // already delivered
            $code = 'PCH-' . $order->id . '-' . $item->id;
            Asset::create(['code' => $code, 'name' => $item->name, 'customer_id' => $order->user_id, 'order_id' => $order->id, 'order_item_id' => $item->id,
                'product_id' => $item->product_id, 'source' => 'purchased', 'status' => 'Active', 'health_score' => 100,
                'installed_on' => now(), 'delivered_on' => now(), 'warranty_until' => now()->addDays(config('jetflo.warranty_days')),
                'next_maintenance' => now()->addDays(config('jetflo.maintenance_cycle_days')),
                'image_url' => $item->product->image_url ?? null, 'valve_type' => $item->product->category->name ?? null]);
            $made++;
        }
        if ($order->status !== 'Delivered') $order->update(['status' => 'Delivered']);
        ActivityLog::create(['user_id' => $r->user()->id, 'action' => 'Delivered & tagged valves', 'target' => $order->number]);
        return back()->with('ok', $made ? "{$made} valve(s) added to the customer's \"My Valves\" page." : 'Order already tagged as delivered; no new valves to add.');
    }

    /** Purchaser's valves + alerts, and "request service". */
    public function valves(Request $r)
    {
        $u = $r->user();
        return view('account.valves', ['assets' => $u->assets()->orderBy('code')->get(), 'alerts' => $u->alerts()->with('asset')->latest()->get()]);
    }

    public function service(Request $r, Asset $asset)
    {
        abort_unless($asset->customer_id === $r->user()->id, 403);
        $u = $r->user();
        Enquiry::create(['product_id' => $asset->product_id, 'name' => $u->name, 'company' => $u->company, 'email' => $u->email, 'phone' => $u->phone, 'message' => "SERVICE REQUEST for valve {$asset->code} ({$asset->name}) at {$asset->location}."]);
        Mailer::send([config('jetflo.email'), $u->email], "Service request – {$asset->code}", "{$u->name} ({$u->company}) requested maintenance for valve {$asset->code} – {$asset->name}.\nLocation: {$asset->location}\nNext maintenance due: " . optional($asset->next_maintenance)->format('d M Y'));
        return back()->with('ok', 'Service request sent. Our team will contact you.');
    }
}

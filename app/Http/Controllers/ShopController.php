<?php
namespace App\Http\Controllers;
use App\Models\{Enquiry, Order, Product};
use Illuminate\Http\Request;
use App\Support\Mailer;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function enquire(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:120', 'company' => 'nullable|max:120', 'email' => 'required|email', 'phone' => 'nullable|max:30',
            'quantity' => 'nullable|integer|min:1', 'message' => 'nullable|max:2000', 'product' => 'nullable|string|max:200']);
        $p = Product::where('name', $d['product'] ?? '')->first();
        Enquiry::create(collect($d)->except('product')->all() + ['product_id' => $p?->id]);
        $body = "Name: {$d['name']}\nCompany: " . ($d['company'] ?? '-') . "\nEmail: {$d['email']}\nPhone: " . ($d['phone'] ?? '-') . "\nProduct: " . ($p->name ?? 'General') . "\nQty: " . ($d['quantity'] ?? '-') . "\n\n" . ($d['message'] ?? '');
        Mailer::send(config('jetflo.email'), 'New enquiry from ' . $d['name'], $body);
        Mailer::send($d['email'], 'We received your enquiry – ' . config('jetflo.name'), "Dear {$d['name']},\n\nThank you for contacting us. Our team will reply shortly.\n\nYour message:\n$body");
        return back()->with('ok', 'Thank you! Your request has been received. A confirmation was emailed to you.');
    }

    public function place(Request $r)
    {
        $r->validate(['cart' => 'required|json', 'pay' => 'required|in:card,upi,net,bank', 'ship_name' => 'required|max:120', 'ship_phone' => 'required|max:30',
            'ship_address' => 'required|max:500', 'ship_city' => 'nullable|max:100', 'ship_pin' => 'nullable|max:12', 'gst' => 'nullable|max:20']);
        $lines = collect(json_decode($r->cart, true))->map(function ($l) {
            $p = Product::where('slug', $l['slug'] ?? '')->where('is_published', true)->first();
            return $p ? ['p' => $p, 'q' => max(1, (int) ($l['qty'] ?? 1))] : null; // price always read from the database
        })->filter();
        if ($lines->isEmpty()) return back()->with('err', 'Your cart is empty.');

        $order = DB::transaction(function () use ($r, $lines) {
            $o = Order::create(['user_id' => $r->user()->id, 'number' => 'ORD-' . now()->format('ymd') . '-' . random_int(1000, 9999),
                'total' => $lines->sum(fn($l) => $l['p']->price * $l['q']), 'payment_method' => $r->pay] + $r->only('ship_name', 'ship_phone', 'ship_address', 'ship_city', 'ship_pin', 'gst'));
            foreach ($lines as $l) $o->items()->create(['product_id' => $l['p']->id, 'name' => $l['p']->name, 'price' => $l['p']->price, 'qty' => $l['q']]);
            return $o->load('items');
        });
        $txt = "Order {$order->number} placed. Total Rs " . number_format($order->total) . "\n\n" . $order->items->map(fn($i) => "{$i->name} x{$i->qty}")->implode("\n") . "\n\nShip to: {$order->ship_name}, {$order->ship_address}\nView / pay: " . route('account.orders.show', $order);
        Mailer::send([$r->user()->email, config('jetflo.email')], "Order confirmation {$order->number}", $txt);
        return redirect()->route('account.orders.show', $order)->with('ok', "Order {$order->number} placed. Please complete the payment below.")->with('clear_cart', true);
    }

    public function orders(Request $r) { return view('account.orders', ['orders' => $r->user()->orders()->withCount('items')->latest()->get()]); }
}

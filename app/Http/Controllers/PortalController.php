<?php
namespace App\Http\Controllers;
use App\Models\{ActivityLog, Alert, Asset, Maintenance, User};
use App\Support\{Notifier, Perms, Portal};
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function dashboard(Request $r)
    {
        $u = $r->user(); $ids = Portal::assetIds($u); $eng = $ids !== null;
        $scope = fn($q, $c = 'asset_id') => $eng ? $q->whereIn($c, $ids) : $q;
        $assets = $scope(Asset::query(), 'id');
        $open = $scope(Alert::where('status', '!=', 'Resolved'));
        $k = [['⚙', (clone $assets)->count(), $eng ? 'My assets' : 'Total assets'], ['♥', (int) round((clone $assets)->avg('health_score')), 'Avg. health score'],
              ['🔔', (clone $open)->count(), 'Active alerts'], ['🛠', $scope(Maintenance::whereIn('status', ['Scheduled', 'In Progress']))->count(), 'Open maintenance']];
        $n = max(1, (clone $assets)->whereNotNull('health_score')->count());
        $cnt = fn($lo, $hi) => (int) round((clone $assets)->whereBetween('health_score', [$lo, $hi])->count() / $n * 100);
        $dist = [['Healthy', 'ok', $cnt(90, 100)], ['Good / Monitor', 'info', $cnt(70, 89)], ['Warning', 'warn', $cnt(40, 69)], ['Critical', 'bad', $cnt(0, 39)]];
        $trend = collect(range(5, 0))->map(fn($i) => [now()->subMonths($i)->format('M'), $scope(Alert::whereBetween('created_at', [now()->subMonths($i)->startOfMonth(), now()->subMonths($i)->endOfMonth()]))->count()])->all();
        $recent = $open->with('asset')->latest()->limit(6)->get();
        return view('portal.dashboard', compact('k', 'dist', 'trend', 'recent', 'eng'));
    }

    public function page(Request $r, string $page)
    {
        abort_if(in_array($page, ['users', 'logs']) && $r->user()->role !== 'super_admin', 403);
        abort_if($r->user()->role === 'engineer' && !in_array($page, ['assets', 'maintenance', 'alerts']), 403);
        return view('portal.table', Portal::table($page, $r->user()) ?? abort(404));
    }

    /** Customer detail: their valves and alerts — admin roles only (route-level RoleCheck). */
    public function asset(Asset $asset)
    {
        return view('portal.asset', ['a' => $asset->load(['customer', 'engineers', 'alerts', 'maintenances.technician', 'readings' => fn($q) => $q->latest('recorded_at')->limit(10)])]);
    }

    public function runReminders()
    {
        \Illuminate\Support\Facades\Artisan::call('jetflo:reminders');
        return back()->with('ok', trim(\Illuminate\Support\Facades\Artisan::output()));
    }

    public function permissions()
    {
        return view('portal.permissions', ['admins' => User::where('role', 'limited_admin')->orderBy('name')->get()]);
    }

    public function permissionsUpdate(Request $r, User $user)
    {
        abort_unless($user->role === 'limited_admin', 404);
        $user->update(['can_manage_valves' => $r->boolean('can_manage_valves')]);
        ActivityLog::create(['user_id' => auth()->id(), 'action' => 'Updated permission: manage customer valves', 'target' => $user->name]);
        return back()->with('ok', "Permission updated for {$user->name}.");
    }

    public function customer(User $user)
    {
        abort_unless($user->role === 'purchaser', 404);
        return view('portal.customer', ['c' => $user, 'assets' => $user->assets()->orderBy('code')->get(), 'alerts' => $user->alerts()->with('asset')->latest()->get()]);
    }

    public function notifyForm(string $kind)
    {
        abort_unless(Perms::canManageValves(auth()->user()), 403, "You don't have permission to manage customer valves, alerts and maintenance.");
        return view('portal.notify', ['kind' => $kind, 'assets' => Asset::orderBy('code')->get(), 'engineers' => User::where('role', 'engineer')->get()]);
    }

    public function notifyStore(Request $r)
    {
        abort_unless(Perms::canManageValves($r->user()), 403, "You don't have permission to manage customer valves, alerts and maintenance.");
        $d = $r->validate(['kind' => 'required|in:Alert,Maintenance', 'asset' => 'required|exists:assets,code', 'type' => 'required|max:60', 'severity' => 'nullable|in:Low,Medium,High,Critical',
            'date' => 'nullable|date', 'assignee' => 'nullable|exists:users,id', 'message' => 'nullable|max:2000', 'email_to' => 'required|email', 'email_cc' => 'nullable|email']);
        $asset = Asset::where('code', $d['asset'])->firstOrFail();
        if ($d['kind'] === 'Alert') {
            $rec = Alert::create(['asset_id' => $asset->id, 'customer_id' => $asset->customer_id, 'type' => $d['type'], 'severity' => $d['severity'] ?? 'Medium', 'message' => $d['message'] ?? null,
                'assigned_to' => $d['assignee'] ?? null, 'email_to' => $d['email_to']]);
        } else {
            $rec = Maintenance::create(['asset_id' => $asset->id, 'type' => $d['type'], 'scheduled_on' => $d['date'] ?? null, 'description' => $d['message'] ?? null,
                'assigned_to' => $d['assignee'] ?? null, 'email_to' => $d['email_to']]);
        }
        ActivityLog::create(['user_id' => $r->user()->id, 'action' => "Created {$d['kind']}", 'target' => $asset->code]);
        $msg = $r->boolean('email_send') ? (Notifier::record($d['kind'], $rec, $d['email_cc'] ?? null) ? ' Email sent to the recipient, the valve\'s company and the assigned engineer.' : ' (Email could not be sent — check MAIL_* settings.)') : '';
        return redirect()->route('admin.page', ['page' => strtolower($d['kind']) . 's'])->with('ok', "{$d['kind']} saved." . $msg);
    }

}

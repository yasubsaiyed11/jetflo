<?php
namespace App\Support;
use App\Models\{ActivityLog, Alert, Asset, Enquiry, Maintenance, Product, User};

class Portal
{
    /** null = unrestricted (admins); array = asset ids an engineer may see. */
    public static function assetIds(User $u): ?array
    {
        return $u->role === 'engineer' ? $u->assignedAssets()->pluck('assets.id')->all() : null;
    }

    public static function band(?int $s): string
    {
        return is_null($s) ? 'No data' : ($s >= 90 ? "$s · Healthy" : ($s >= 70 ? "$s · Good" : ($s >= 40 ? "$s · Warning" : "$s · Critical")));
    }

    public static function table(string $page, User $u): ?array
    {
        $ids = self::assetIds($u);
        $scope = fn($q, $col = 'asset_id') => $ids === null ? $q : $q->whereIn($col, $ids);
        $links = [];
        switch ($page) {
            case 'products':
                $rows = Product::with('category')->latest()->get()->map(fn($p) => [$p->name, $p->category->name, $p->is_published ? 'Published' : 'Draft', $p->updated_at->format('d M')])->all();
                $d = ['Products', ['Product', 'Category', 'Status', 'Updated'], $rows, null]; break;
            case 'enquiries':
                $rows = Enquiry::with('product')->latest()->get()->map(fn($e) => [$e->name, $e->company ?: '—', $e->product->name ?? 'General', $e->quantity ?: '—', $e->status])->all();
                $d = ['Enquiries', ['Customer', 'Company', 'Product', 'Qty', 'Status'], $rows, null]; break;
            case 'customers':
                $c = User::where('role', 'purchaser')->withCount(['assets', 'orders'])->get();
                $rows = $c->map(fn($x) => [$x->name, $x->company ?: '—', $x->email, $x->assets_count, Alert::where('customer_id', $x->id)->where('status', '!=', 'Resolved')->count() . ' open alerts'])->all();
                $links = $c->map(fn($x) => route('admin.customers.show', $x))->all();
                $d = ['Customers', ['Name', 'Company', 'Email', 'Valves', 'Alerts'], $rows, null]; break;
            case 'assets':
                $a = $scope(Asset::with('customer'), 'id')->orderBy('code')->get();
                $rows = $a->map(fn($x) => [$x->code, $x->name, $x->customer->company ?? $x->customer->name ?? '—', $x->location ?: '—', self::band($x->health_score), $x->status])->all();
                if ($ids === null) $links = $a->map(fn($x) => route('admin.assets.show', $x))->all();
                $d = [$ids === null ? 'Assets' : 'My Assets', ['Asset code', 'Name', 'Customer', 'Location', 'Health', 'Status'], $rows, null]; break;
            case 'maintenance':
                $m = $scope(Maintenance::with(['asset', 'technician']))->orderByDesc('scheduled_on')->get();
                $rows = $m->map(fn($x) => ['MNT-' . str_pad($x->id, 3, '0', STR_PAD_LEFT), $x->asset->code, $x->type, optional($x->scheduled_on)->format('d M Y') ?: '—', $x->technician->name ?? 'Unassigned', $x->status])->all();
                $d = ['Maintenance', ['ID', 'Asset', 'Type', 'Scheduled', 'Technician', 'Status'], $rows, $u->isAdmin() ? 'Schedule maintenance' : null]; break;
            case 'alerts':
                $a = $scope(Alert::with(['asset', 'customer']))->latest()->get();
                $adm = $u->isAdmin(); // customer details are shown to admins only
                $rows = $a->map(fn($x) => array_merge([$x->created_at->format('d M H:i'), $x->asset->code], $adm ? [$x->customer->company ?? $x->customer->name ?? '—'] : [], [$x->type, $x->severity, $x->status]))->all();
                $d = ['Alerts', array_merge(['Time', 'Asset'], $adm ? ['Customer'] : [], ['Type', 'Severity', 'Status']), $rows, $adm ? 'Create alert' : null]; break;
            case 'reports':
                $d = ['Reports', ['Report', 'Description', 'Records'], [['Asset inventory', 'All assets and status', Asset::count()], ['Open alerts', 'Unresolved alerts', Alert::where('status', '!=', 'Resolved')->count()], ['Maintenance history', 'All jobs', Maintenance::count()]], null]; break;
            case 'users':
                $rows = User::orderBy('role')->get()->map(fn($x) => [$x->name, $x->email, ucwords(str_replace('_', ' ', $x->role)), $x->is_active ? 'Active' : 'Inactive'])->all();
                $d = ['Users', ['Name', 'Email', 'Role', 'Status'], $rows, null]; break;
            case 'logs':
                $rows = ActivityLog::with('user')->latest()->limit(100)->get()->map(fn($x) => [$x->created_at->format('d M H:i'), $x->user->name ?? 'System', $x->action, $x->target ?: '—'])->all();
                $d = ['Activity Logs', ['Time', 'User', 'Action', 'Target'], $rows, null]; break;
            default: return null;
        }
        return ['page' => $page, 'title' => $d[0], 'cols' => $d[1], 'rows' => $d[2], 'action' => $d[3], 'links' => $links];
    }
}

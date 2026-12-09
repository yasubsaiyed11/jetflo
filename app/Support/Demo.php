<?php
namespace App\Support;
use App\Models\{Category, Product};

/** Catalogue + navigation helpers (database-backed; class name kept so the views stay unchanged). */
class Demo
{
    public static function categories(): array { return Category::orderBy('name')->pluck('name')->all(); }

    public static function row(Product $p): array
    {
        return ['slug' => $p->slug, 'name' => $p->name, 'cat' => $p->category->name, 'price' => $p->price, 'desc' => $p->description, 'image' => $p->image_url,
            'material' => $p->material, 'size_range' => $p->size_range, 'pressure_rating' => $p->pressure_rating, 'connection_type' => $p->connection_type, 'applications' => $p->applications,
            'usage' => $p->usage_text, 'install' => $p->install_text, 'install_image' => $p->install_image_url, 'gst_rate' => (float) $p->gst_rate];
    }

    public static function products(?string $q = null, ?string $cat = null): array
    {
        return Product::with('category')->where('is_published', true)
            ->when($q, fn($x) => $x->where('name', 'like', "%$q%"))
            ->when($cat, fn($x) => $x->whereHas('category', fn($c) => $c->where('name', $cat)))
            ->orderBy('name')->get()->map(fn($p) => self::row($p))->all();
    }

    public static function product(string $slug): array
    {
        return self::row(Product::with('category')->where('slug', $slug)->where('is_published', true)->firstOrFail());
    }

    public static function home(string $role): string
    {
        return match ($role) {
            'super_admin', 'limited_admin' => route('admin.dashboard'),
            'engineer' => route('engineer.dashboard'),
            default => route('account.profile'),
        };
    }

    public static function nav(string $role): array
    {
        if ($role === 'engineer') return [['Dashboard', 'engineer.dashboard', 'grid'], ['My Assets', 'engineer.page', 'cog', 'assets'], ['Maintenance', 'engineer.page', 'wrench', 'maintenance'], ['Alerts', 'engineer.page', 'bell', 'alerts']];
        $items = [['Dashboard', 'admin.dashboard', 'grid'], ['Products', 'admin.page', 'box', 'products'], ['Enquiries', 'admin.page', 'mail', 'enquiries'], ['Customers', 'admin.page', 'users', 'customers'],
            ['Assets', 'admin.page', 'cog', 'assets'], ['Maintenance', 'admin.page', 'wrench', 'maintenance'], ['Alerts', 'admin.page', 'bell', 'alerts'], ['Reports', 'admin.page', 'chart', 'reports']];
        if ($role === 'super_admin') {
            $c = fn($l, $i, $r) => [$l, 'admin.crud.index', $i, $r, 'res'];
            return [['Dashboard', 'admin.dashboard', 'grid'], $c('Products', 'box', 'products'), $c('Categories', 'list', 'categories'), $c('Enquiries', 'mail', 'enquiries'), ['Customers', 'admin.page', 'users', 'customers'],
                $c('Orders', 'chart', 'orders'), $c('Assets (valves)', 'cog', 'assets'), $c('Maintenance', 'wrench', 'maintenances'), $c('Alerts', 'bell', 'alerts'), $c('Certificates', 'list', 'certificates'),
                $c('Home slides', 'box', 'slides'), $c('Top-bar notices', 'bell', 'announcements'), $c('Client logos', 'users', 'partners'), $c('Users', 'users', 'users'), ['Reports', 'admin.page', 'chart', 'reports'], ['Permissions', 'admin.permissions', 'lock'], ['Activity Logs', 'admin.page', 'list', 'logs']];
        }
        return $items;
    }
}

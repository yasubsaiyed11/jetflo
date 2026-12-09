<?php
namespace App\Support;
use App\Models\{Partner, Alert, Announcement, Asset, Category, Certificate, Enquiry, Maintenance, Order, Product, Slide, User};

/** Field definitions that drive the Super Admin add / edit / delete screens. */
class Resources
{
    public static function get(string $k): ?array { return self::all()[$k] ?? null; }

    public static function all(): array
    {
        $cust = fn() => User::where('role', 'purchaser')->orderBy('company')->get()->mapWithKeys(fn($u) => [$u->id => ($u->company ?: $u->name) . ' (' . $u->email . ')'])->all();
        $eng = fn() => User::where('role', 'engineer')->pluck('name', 'id')->all();
        $assets = fn() => Asset::orderBy('code')->get()->mapWithKeys(fn($a) => [$a->id => $a->code . ' – ' . $a->name])->all();
        $cats = fn() => Category::orderBy('name')->pluck('name', 'id')->all();
        $prods = fn() => Product::orderBy('name')->pluck('name', 'id')->all();
        $o = fn(...$v) => array_combine($v, $v);
        $f = fn($n, $l, $t = 'text', $x = []) => ['name' => $n, 'label' => $l, 'type' => $t] + $x;

        return [
            'products' => ['title' => 'Products', 'model' => Product::class, 'with' => ['category'], 'slug' => 'name',
                'columns' => ['Name' => 'name', 'Category' => 'category.name', 'Price (₹)' => 'price', 'Published' => 'is_published'],
                'fields' => [$f('category_id', 'Category', 'select', ['options' => $cats, 'req' => true]), $f('name', 'Name', 'text', ['req' => true]), $f('slug', 'Slug (auto if empty)', 'text', ['unique' => 'products']),
                    $f('description', 'Description', 'textarea'), $f('price', 'Price (₹)', 'number', ['req' => true]), $f('image_url', 'Main image URL', 'url'), $f('material', 'Material'), $f('size_range', 'Size range'),
                    $f('pressure_rating', 'Pressure rating'), $f('connection_type', 'Connection type'), $f('applications', 'Applications'),
                    $f('usage_text', "What is it used for? (plain-language, for buyers who don't know valves)", 'textarea'),
                    $f('install_text', 'Where / how is it typically installed?', 'textarea'),
                    $f('install_image_url', 'Installation / application photo URL', 'url'),
                    $f('gst_rate', 'GST rate % for this product', 'number', ['req' => true]),
                    $f('is_published', 'Published', 'checkbox', ['default' => 1])]],
            'categories' => ['title' => 'Categories', 'model' => Category::class, 'slug' => 'name', 'columns' => ['Name' => 'name', 'Slug' => 'slug'],
                'fields' => [$f('name', 'Name', 'text', ['req' => true]), $f('slug', 'Slug (auto if empty)', 'text', ['unique' => 'categories'])]],
            'users' => ['title' => 'Users', 'model' => User::class, 'columns' => ['Name' => 'name', 'Email' => 'email', 'Company' => 'company', 'Role' => 'role', 'Active' => 'is_active'],
                'fields' => [$f('name', 'Name', 'text', ['req' => true]), $f('email', 'Email', 'email', ['req' => true, 'unique' => 'users']),
                    $f('role', 'Role', 'select', ['options' => $o('super_admin', 'limited_admin', 'engineer', 'purchaser'), 'req' => true]), $f('phone', 'Phone'), $f('company', 'Company'),
                    $f('address', 'Address', 'textarea'), $f('is_active', 'Active', 'checkbox', ['default' => 1]), $f('can_manage_valves', 'Can manage customer valves, alerts & maintenance (Limited Admin only)', 'checkbox', ['default' => 1]), $f('password', 'Password (leave blank to keep)', 'password')]],
            'assets' => ['title' => 'Assets (valves)', 'model' => Asset::class, 'with' => ['customer'], 'columns' => ['Code' => 'code', 'Name' => 'name', 'Company' => 'customer.company', 'Source' => 'source', 'Status' => 'status', 'Health' => 'health_score', 'Next maintenance' => 'next_maintenance'],
                'fields' => [$f('code', 'Asset code', 'text', ['req' => true, 'unique' => 'assets']), $f('name', 'Name', 'text', ['req' => true]), $f('valve_type', 'Valve type'), $f('serial_no', 'Serial no.'), $f('location', 'Location'),
                    $f('customer_id', 'Company / customer (who the valve was supplied to)', 'select', ['options' => $cust, 'nullable' => true]), $f('product_id', 'Product', 'select', ['options' => $prods, 'nullable' => true]),
                    $f('status', 'Status', 'select', ['options' => $o('Active', 'Under Maintenance', 'Critical', 'Inactive'), 'req' => true]), $f('health_score', 'Health score (0-100)', 'number'), $f('running_hours', 'Running hours', 'number'),
                    $f('installed_on', 'Installed on', 'date'), $f('next_maintenance', 'Next maintenance date', 'date'), $f('image_url', 'Image URL', 'url'), $f('description', 'Description', 'textarea')]],
            'maintenances' => ['title' => 'Maintenance', 'model' => Maintenance::class, 'with' => ['asset', 'technician'], 'columns' => ['Valve' => 'asset.code', 'Type' => 'type', 'Scheduled' => 'scheduled_on', 'Technician' => 'technician.name', 'Status' => 'status'],
                'fields' => [$f('asset_id', 'Valve', 'select', ['options' => $assets, 'req' => true]), $f('type', 'Type', 'select', ['options' => $o('Preventive', 'Corrective', 'Inspection', 'Emergency'), 'req' => true]),
                    $f('scheduled_on', 'Scheduled date', 'date'), $f('assigned_to', 'Technician', 'select', ['options' => $eng, 'nullable' => true]), $f('status', 'Status', 'select', ['options' => $o('Scheduled', 'In Progress', 'Completed', 'Cancelled'), 'req' => true]),
                    $f('description', 'Description', 'textarea'), $f('work_performed', 'Work performed', 'textarea'), $f('email_to', 'Email this to (optional)', 'email')],
                'after' => fn($item, $created) => $created ? Notifier::record('Maintenance', $item) : null],
            'alerts' => ['title' => 'Alerts', 'model' => Alert::class, 'with' => ['asset', 'customer'], 'columns' => ['Valve' => 'asset.code', 'Company' => 'customer.company', 'Type' => 'type', 'Severity' => 'severity', 'Status' => 'status'],
                'fields' => [$f('asset_id', 'Valve', 'select', ['options' => $assets, 'req' => true]), $f('type', 'Alert type', 'text', ['req' => true]),
                    $f('severity', 'Severity', 'select', ['options' => $o('Low', 'Medium', 'High', 'Critical'), 'req' => true]), $f('status', 'Status', 'select', ['options' => $o('New', 'Acknowledged', 'In Progress', 'Resolved'), 'req' => true]),
                    $f('message', 'Message', 'textarea'), $f('assigned_to', 'Assign to engineer', 'select', ['options' => $eng, 'nullable' => true]), $f('email_to', 'Email this to (optional)', 'email')],
                'before' => fn($d) => $d + ['customer_id' => Asset::find($d['asset_id'])?->customer_id],
                'after' => fn($item, $created) => $created ? Notifier::record('Alert', $item) : null],
            'enquiries' => ['title' => 'Enquiries', 'model' => Enquiry::class, 'with' => ['product'], 'no_create' => true, 'columns' => ['Name' => 'name', 'Company' => 'company', 'Email' => 'email', 'Product' => 'product.name', 'Qty' => 'quantity', 'Status' => 'status'],
                'fields' => [$f('status', 'Status', 'select', ['options' => $o('New', 'Contacted', 'Quotation Sent', 'Closed'), 'req' => true]), $f('internal_notes', 'Internal notes', 'textarea')]],
            'orders' => ['title' => 'Orders', 'model' => Order::class, 'with' => ['user'], 'no_create' => true, 'columns' => ['Order' => 'number', 'Customer' => 'user.name', 'Total (₹)' => 'total', 'Payment' => 'payment_status', 'Status' => 'status'],
                'fields' => [$f('payment_status', 'Payment status (set Paid to issue a receipt)', 'select', ['options' => $o('Pending', 'Paid', 'Failed', 'Refunded'), 'req' => true]), $f('status', 'Order status', 'select', ['options' => $o('Processing', 'Shipped', 'Delivered', 'Cancelled'), 'req' => true]), $f('payment_ref', 'Payment reference')],
                'after' => function ($item, $created) { if ($item->payment_status === 'Paid' && !$item->paid_at) { $item->update(['payment_status' => 'Pending']); $item->markPaid($item->payment_ref ?: 'manual'); } }],
            'certificates' => ['title' => 'Certificates', 'model' => Certificate::class, 'columns' => ['Title' => 'title', 'Issued by' => 'issued_by', 'PDF' => 'url'],
                'fields' => [$f('title', 'Title', 'text', ['req' => true]), $f('issued_by', 'Issued by'), $f('description', 'Description', 'textarea'), $f('file', 'Upload PDF', 'file'), $f('pdf_url', 'or PDF link (URL)', 'url')]],
            'slides' => ['title' => 'Home slides', 'model' => Slide::class, 'columns' => ['Title' => 'title', 'Image' => 'image_url', 'Order' => 'sort_order', 'Active' => 'is_active'],
                'fields' => [$f('title', 'Title'), $f('subtitle', 'Subtitle'), $f('image_url', 'Image URL', 'url', ['req' => true]), $f('link', 'Link (optional)', 'url'), $f('sort_order', 'Sort order', 'number'), $f('is_active', 'Active', 'checkbox', ['default' => 1])]],
            'partners' => ['title' => 'Client logos (home page)', 'model' => Partner::class, 'columns' => ['Name' => 'name', 'Logo' => 'logo_url', 'Order' => 'sort_order', 'Active' => 'is_active'],
                'fields' => [$f('name', 'Company name'), $f('logo_url', 'Logo image URL', 'url', ['req' => true]), $f('link', 'Website (optional)', 'url'), $f('sort_order', 'Sort order', 'number'), $f('is_active', 'Active', 'checkbox', ['default' => 1])]],
            'announcements' => ['title' => 'Top-bar announcements', 'model' => Announcement::class, 'columns' => ['Message' => 'message', 'Link' => 'link', 'Active' => 'is_active'],
                'fields' => [$f('message', 'Message', 'text', ['req' => true]), $f('link', 'Link (optional)', 'url'), $f('is_active', 'Active', 'checkbox', ['default' => 1])]],
        ];
    }
}

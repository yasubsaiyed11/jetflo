<?php
namespace Database\Seeders;
use App\Models\{ActivityLog, Alert, Asset, Enquiry, Maintenance, Order, Product, SensorReading, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * SAMPLE / DEMONSTRATION DATA. Replace product specs, image URLs and credentials with real, verified data
 * before going live. Default password "password" is for local development only.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pw = Hash::make('password');
        $u = fn($n, $e, $r, $x = []) => User::create(['name' => $n, 'email' => $e, 'role' => $r, 'password' => $pw] + $x);
        $super = $u('Super Admin', 'super@jetflo.test', 'super_admin');
        $u('Limited Admin', 'admin@jetflo.test', 'limited_admin');
        $eng = $u('Ravi Engineer', 'engineer@jetflo.test', 'engineer', ['phone' => '9000000001']);
        $eng2 = $u('Mina Engineer', 'engineer2@jetflo.test', 'engineer');
        $c1 = $u('Amit Sharma', 'amit@acmepumps.test', 'purchaser', ['company' => 'Acme Pumps Pvt Ltd', 'phone' => '9000000010', 'address' => 'Plot 4, GIDC, Ahmedabad']);
        $c2 = $u('Rina Patel', 'rina@deltasteel.test', 'purchaser', ['company' => 'Delta Steel Works', 'phone' => '9000000011', 'address' => 'Sector 7, Vadodara']);
        $c3 = $u('Kiran Shah', 'kiran@aquaflow.test', 'purchaser', ['company' => 'AquaFlow Utilities', 'phone' => '9000000012', 'address' => 'Ring Road, Surat']);

        $this->call(CatalogSeeder::class);
        $products = Product::with('category')->orderBy('id')->get()->values()->all();

        $defs = [['AST-001', 'Main Line Gate Valve', 0, $c1, 'Plant A – Ahmedabad', 92, 'Active', $eng], ['AST-002', 'Boiler Feed Globe Valve', 2, $c1, 'Plant A – Boiler House', 58, 'Under Maintenance', $eng],
                 ['AST-003', 'Cooling Check Valve', 6, $c2, 'Unit 2 – Vadodara', 31, 'Critical', $eng], ['AST-004', 'Inlet Butterfly Valve', 8, $c2, 'Unit 1 – Vadodara', 76, 'Active', $eng2],
                 ['AST-005', 'Pump Discharge Ball Valve', 4, $c3, 'Pumping Station 3', 88, 'Active', $eng2], ['AST-006', 'Strainer Line 2', 10, $c3, 'Treatment Plant', 64, 'Active', $eng2]];
        $assets = [];
        foreach ($defs as $k => [$code, $name, $pi, $cust, $loc, $h, $st, $e]) {
            $a = Asset::create(['code' => $code, 'name' => $name, 'valve_type' => $products[$pi % 3]->category->name, 'serial_no' => 'SN-' . (1000 + $k), 'location' => $loc, 'customer_id' => $cust->id,
                'product_id' => $products[$pi % 3]->id, 'status' => $st, 'health_score' => $h, 'running_hours' => 1200 + $k * 850, 'installed_on' => now()->subMonths(8 + $k * 3),
                'next_maintenance' => now()->addDays(10 + $k * 12), 'image_url' => $products[$pi % 3]->image_url]);
            $a->engineers()->attach($e->id, ['assigned_by' => $super->id, 'starts_on' => now()->subMonths(2)]);
            foreach (range(0, 3) as $d) SensorReading::create(['asset_id' => $a->id, 'temperature' => 55 + $k * 4 + $d, 'pressure' => 6 + $k * .3, 'vibration' => 1.2 + (100 - $h) / 40, 'flow_rate' => 120 - $k * 5,
                'recorded_at' => now()->subDays($d), 'source' => 'demo']);
            $assets[$code] = $a;
        }

        $al = fn($code, $type, $sev, $msg, $st, $to, $ago) => Alert::create(['asset_id' => $assets[$code]->id, 'customer_id' => $assets[$code]->customer_id, 'type' => $type, 'severity' => $sev,
            'message' => $msg, 'status' => $st, 'assigned_to' => $to, 'created_at' => now()->subDays($ago)]);
        $al('AST-003', 'High vibration', 'Critical', 'Vibration above configured limit.', 'New', $eng->id, 1);
        $al('AST-003', 'High temperature', 'High', 'Temperature trending upward.', 'Acknowledged', $eng->id, 4);
        $al('AST-002', 'Maintenance due', 'Medium', 'Preventive service due.', 'In Progress', $eng->id, 6);
        $al('AST-006', 'Pressure out of range', 'High', 'Differential pressure high across strainer.', 'New', $eng2->id, 2);
        $al('AST-004', 'Stale readings', 'Low', 'No reading in 48 hours.', 'Resolved', $eng2->id, 12);
        $al('AST-001', 'Maintenance due', 'Low', 'Annual inspection upcoming.', 'Resolved', $eng->id, 30);

        $m = fn($code, $t, $d, $st, $to) => Maintenance::create(['asset_id' => $assets[$code]->id, 'type' => $t, 'scheduled_on' => now()->addDays($d), 'assigned_to' => $to->id, 'status' => $st, 'description' => "$t service"]);
        $m('AST-002', 'Preventive', 5, 'In Progress', $eng); $m('AST-003', 'Emergency', -1, 'Scheduled', $eng); $m('AST-006', 'Inspection', 9, 'Scheduled', $eng2); $m('AST-001', 'Preventive', -20, 'Completed', $eng);

        Enquiry::create(['product_id' => $products[0]->id, 'name' => 'Amit Sharma', 'company' => 'Acme Pumps Pvt Ltd', 'email' => 'amit@acmepumps.test', 'quantity' => 20, 'message' => 'Need quotation.']);
        Enquiry::create(['product_id' => $products[1]->id, 'name' => 'Rina Patel', 'company' => 'Delta Steel Works', 'email' => 'rina@deltasteel.test', 'quantity' => 8, 'status' => 'Quotation Sent']);

        $o = Order::create(['user_id' => $c1->id, 'number' => 'ORD-DEMO-1001', 'total' => $products[0]->price * 2, 'payment_method' => 'bank', 'payment_status' => 'Paid', 'status' => 'Shipped',
            'ship_name' => $c1->name, 'ship_phone' => '9000000010', 'ship_address' => $c1->address]);
        $o->items()->create(['product_id' => $products[0]->id, 'name' => $products[0]->name, 'price' => $products[0]->price, 'qty' => 2]);
        ActivityLog::create(['user_id' => $super->id, 'action' => 'Seeded demo data']);
        $this->call(ContentSeeder::class);
    }
}

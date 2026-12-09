<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            // Only meaningful for limited_admin — Super Admin always has full access. Toggled from Admin → Users or Admin → Permissions.
            $t->boolean('can_manage_valves')->default(true)->after('is_active');
        });
        Schema::table('assets', function (Blueprint $t) {
            $t->foreignId('order_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
            $t->foreignId('order_item_id')->nullable()->after('order_id')->constrained('order_items')->nullOnDelete();
            $t->string('source', 20)->default('supplied')->after('order_item_id'); // supplied (admin-added) | purchased (from an order)
            $t->date('delivered_on')->nullable()->after('installed_on');
            $t->date('warranty_until')->nullable()->after('delivered_on');
        });
    }
    public function down(): void {
        Schema::table('assets', fn(Blueprint $t) => $t->dropConstrainedForeignId('order_id'));
        Schema::table('assets', fn(Blueprint $t) => $t->dropConstrainedForeignId('order_item_id'));
        Schema::table('assets', fn(Blueprint $t) => $t->dropColumn(['source', 'delivered_on', 'warranty_until']));
        Schema::table('users', fn(Blueprint $t) => $t->dropColumn('can_manage_valves'));
    }
};

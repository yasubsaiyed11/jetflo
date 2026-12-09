<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->timestamps(); });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->constrained(); $t->string('name'); $t->string('slug')->unique(); $t->text('description')->nullable();
            $t->unsignedInteger('price')->default(0); $t->string('image_url')->nullable();
            $t->string('material')->nullable(); $t->string('size_range')->nullable(); $t->string('pressure_rating')->nullable();
            $t->string('connection_type')->nullable(); $t->string('applications')->nullable();
            $t->boolean('is_published')->default(true); $t->timestamps();
        });
        Schema::create('product_images', function (Blueprint $t) { $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->string('url'); $t->timestamps(); });
        Schema::create('enquiries', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $t->string('name'); $t->string('company')->nullable();
            $t->string('email'); $t->string('phone', 30)->nullable(); $t->unsignedInteger('quantity')->nullable(); $t->text('message')->nullable();
            $t->string('status', 30)->default('New'); $t->text('internal_notes')->nullable(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained(); $t->string('number')->unique(); $t->unsignedInteger('total');
            $t->string('payment_method', 20); $t->string('payment_status', 20)->default('Pending'); $t->string('status', 20)->default('Processing');
            $t->string('ship_name'); $t->string('ship_phone', 30); $t->text('ship_address'); $t->string('ship_city')->nullable(); $t->string('ship_pin', 12)->nullable(); $t->string('gst', 20)->nullable();
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->unsignedInteger('price'); $t->unsignedInteger('qty'); $t->timestamps();
        });
        Schema::create('assets', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique(); $t->string('name'); $t->string('valve_type')->nullable(); $t->string('serial_no')->nullable();
            $t->string('location')->nullable(); $t->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $t->string('status', 30)->default('Active');
            $t->unsignedTinyInteger('health_score')->nullable(); $t->unsignedInteger('running_hours')->default(0);
            $t->date('installed_on')->nullable(); $t->date('next_maintenance')->nullable(); $t->string('image_url')->nullable(); $t->text('description')->nullable();
            $t->timestamps(); $t->softDeletes();
        });
        Schema::create('asset_assignments', function (Blueprint $t) {
            $t->id(); $t->foreignId('asset_id')->constrained()->cascadeOnDelete(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete(); $t->date('starts_on')->nullable(); $t->date('ends_on')->nullable(); $t->timestamps();
            $t->unique(['asset_id','user_id']);
        });
        Schema::create('sensor_readings', function (Blueprint $t) {
            $t->id(); $t->foreignId('asset_id')->constrained()->cascadeOnDelete(); $t->decimal('temperature',6,2)->nullable(); $t->decimal('pressure',7,2)->nullable();
            $t->decimal('vibration',6,2)->nullable(); $t->decimal('flow_rate',8,2)->nullable(); $t->timestamp('recorded_at')->index(); $t->string('source',30)->default('manual'); $t->timestamps();
        });
        Schema::create('maintenances', function (Blueprint $t) {
            $t->id(); $t->foreignId('asset_id')->constrained()->cascadeOnDelete(); $t->string('type', 20); $t->date('scheduled_on')->nullable();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete(); $t->text('description')->nullable(); $t->text('work_performed')->nullable();
            $t->string('status', 20)->default('Scheduled'); $t->string('email_to')->nullable(); $t->timestamp('completed_at')->nullable(); $t->timestamps();
        });
        Schema::create('alerts', function (Blueprint $t) {
            $t->id(); $t->foreignId('asset_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete(); // owner (purchaser) of the valve — admin-only visibility
            $t->string('type'); $t->string('severity', 12); $t->text('message')->nullable(); $t->string('status', 20)->default('New');
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete(); $t->string('email_to')->nullable();
            $t->timestamp('acknowledged_at')->nullable(); $t->timestamp('resolved_at')->nullable(); $t->timestamps();
        });
        Schema::create('activity_logs', function (Blueprint $t) { $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->string('action'); $t->string('target')->nullable(); $t->timestamps(); });
    }
    public function down(): void { foreach (['activity_logs','alerts','maintenances','sensor_readings','asset_assignments','assets','order_items','orders','enquiries','product_images','products','categories'] as $t) Schema::dropIfExists($t); }
};

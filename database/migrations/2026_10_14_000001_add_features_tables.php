<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) { $t->string('payment_ref')->nullable(); $t->timestamp('paid_at')->nullable(); });
        Schema::table('assets', function (Blueprint $t) { $t->timestamp('last_reminded_at')->nullable(); });
        Schema::create('certificates', function (Blueprint $t) { $t->id(); $t->string('title'); $t->string('issued_by')->nullable(); $t->text('description')->nullable(); $t->string('file')->nullable(); $t->string('pdf_url')->nullable(); $t->timestamps(); });
        Schema::create('slides', function (Blueprint $t) { $t->id(); $t->string('title')->nullable(); $t->string('subtitle')->nullable(); $t->string('image_url'); $t->string('link')->nullable(); $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps(); });
        Schema::create('announcements', function (Blueprint $t) { $t->id(); $t->string('message'); $t->string('link')->nullable(); $t->boolean('is_active')->default(true); $t->timestamps(); });
    }
    public function down(): void {
        Schema::dropIfExists('announcements'); Schema::dropIfExists('slides'); Schema::dropIfExists('certificates');
        Schema::table('assets', fn(Blueprint $t) => $t->dropColumn('last_reminded_at')); Schema::table('orders', fn(Blueprint $t) => $t->dropColumn(['payment_ref', 'paid_at']));
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('purchaser')->index(); // super_admin|limited_admin|engineer|purchaser
            $t->string('phone', 30)->nullable(); $t->string('company')->nullable();
            $t->text('address')->nullable(); $t->boolean('is_active')->default(true);
        });
    }
    public function down(): void { Schema::table('users', fn(Blueprint $t) => $t->dropColumn(['role','phone','company','address','is_active'])); }
};

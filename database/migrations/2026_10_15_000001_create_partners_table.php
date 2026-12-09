<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('partners', function (Blueprint $t) { $t->id(); $t->string('name')->nullable(); $t->string('logo_url'); $t->string('link')->nullable(); $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('partners'); }
};

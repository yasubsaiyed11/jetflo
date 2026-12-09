<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $t) {
            $t->text('usage_text')->nullable();          // what it's for, in plain language
            $t->text('install_text')->nullable();         // where/how it's typically installed
            $t->string('install_image_url')->nullable();  // installation / application photo
            $t->decimal('gst_rate', 5, 2)->default(18.00); // GST % applied to this product
        });
    }
    public function down(): void {
        Schema::table('products', fn(Blueprint $t) => $t->dropColumn(['usage_text', 'install_text', 'install_image_url', 'gst_rate']));
    }
};

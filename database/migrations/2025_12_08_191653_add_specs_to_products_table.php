<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
        $table->string('tipe')->nullable();
        $table->string('resolusi')->nullable();
        $table->string('sensor')->nullable();
        $table->string('lensa')->nullable();
        $table->text('fitur')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['tipe','resolusi','sensor','lensa','fitur']);
        });
    }
};

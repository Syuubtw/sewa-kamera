<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('rents', function (Blueprint $table) {
        $table->dateTime('tanggal_penyewaan')->nullable();
    });
}

public function down()
{
    Schema::table('rents', function (Blueprint $table) {
        $table->dropColumn('tanggal_penyewaan');
    });
}

};

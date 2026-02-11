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
        $table->integer('total_price')->after('end_date')->nullable();
    });
}

public function down()
{
    Schema::table('rents', function (Blueprint $table) {
        $table->dropColumn('total_price');
    });
}


};

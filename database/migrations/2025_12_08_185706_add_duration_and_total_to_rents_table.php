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
        if (!Schema::hasColumn('rents', 'duration_days')) {
            $table->integer('duration_days')->after('start_date');
        }
    });
}


    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('rents', function (Blueprint $table) {
        if (Schema::hasColumn('rents', 'duration_days')) {
            $table->dropColumn('duration_days');
        }
    });
}

};

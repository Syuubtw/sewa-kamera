<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rents', function (Blueprint $table) {
            $table->id();
            $table->string('rental_code')->unique(); // e.g. LR-20261129-ABCD
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->string('customer_nik')->nullable(); // KTP/Passport
            $table->text('customer_address');
            $table->string('guarantee_type')->default('KTP Asli'); // KTP Asli, SIM A/C, Paspor, Kartu Mahasiswa
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_days')->default(1);
            $table->unsignedInteger('price_per_day');
            $table->unsignedInteger('total_price');
            $table->string('payment_method')->default('Transfer Bank / QRIS'); // Transfer Bank, QRIS, Tunai / COD
            $table->string('payment_status')->default('pending'); // pending, paid, refunded
            $table->string('status')->default('pending'); // pending, confirmed, active, completed, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('rents');
    }
};

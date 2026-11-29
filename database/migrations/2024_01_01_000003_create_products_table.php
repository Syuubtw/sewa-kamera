<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('brand'); // Sony, Canon, Fujifilm, Nikon, DJI, Blackmagic, etc.
            $table->string('model_series')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('daily_price'); // IDR per hari
            $table->unsignedInteger('deposit_price')->default(0);
            $table->integer('stock')->default(1);
            $table->string('status')->default('available'); // available, rented, maintenance
            $table->string('sensor')->nullable();
            $table->string('video_resolution')->nullable();
            $table->string('mount')->nullable();
            $table->text('description')->nullable();
            $table->json('includes')->nullable(); // bundled accessories (baterai, charger, memory card, tas)
            $table->boolean('is_featured')->default(false);
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('products');
    }
};

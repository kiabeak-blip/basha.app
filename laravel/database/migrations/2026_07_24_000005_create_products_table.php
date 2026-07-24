<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('type', ['raw', 'prepared', 'menu'])->default('raw');
            $table->enum('unit_type', ['kg', 'piece', 'plate', 'bundle'])->default('kg');
            $table->decimal('min_order_qty', 6, 2)->default(0.5); // e.g. 0.5 kg
            $table->decimal('qty_increment', 6, 2)->default(0.25); // e.g. steps of 0.25 kg
            $table->json('prep_styles')->nullable(); // ["Grill", "Stew", "Kurt"] — only for 'prepared'
            $table->decimal('service_fee', 8, 2)->nullable(); // flat fee added for prepared items
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

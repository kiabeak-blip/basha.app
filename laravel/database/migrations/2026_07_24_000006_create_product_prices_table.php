<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            // nullable: menu items may not use a quality grade at all
            $table->foreignId('quality_grade_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('price', 10, 2); // price per kg / per piece / per plate
            $table->timestamps();

            $table->unique(['product_id', 'quality_grade_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};

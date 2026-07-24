<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('quality_grade_id')->nullable()->constrained();

            $table->decimal('target_qty', 6, 2); // requested kg / pieces
            $table->decimal('actual_qty', 6, 2)->nullable(); // confirmed weight for raw/prepared items
            $table->string('unit_type'); // kg | piece | plate | bundle

            $table->string('prep_style')->nullable(); // e.g. Grill, Stew — only for prepared items
            $table->text('notes')->nullable(); // spice level, side dish, etc.

            $table->decimal('unit_price', 10, 2); // snapshot of price at order time
            $table->decimal('estimated_line_total', 10, 2);
            $table->decimal('final_line_total', 10, 2)->nullable();

            // fulfillment routing: which station handles this line
            $table->enum('station', ['butcher', 'kitchen'])->default('kitchen');
            $table->enum('item_status', ['queued', 'preparing', 'ready'])->default('queued');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

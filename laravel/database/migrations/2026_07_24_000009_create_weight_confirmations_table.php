<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weight_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('confirmed_by')->constrained('users');
            $table->decimal('target_qty', 6, 2);
            $table->decimal('actual_qty', 6, 2);
            $table->decimal('variance_percent', 5, 2); // (actual - target) / target * 100
            $table->boolean('within_tolerance')->default(true); // e.g. within +/-10%
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weight_confirmations');
    }
};

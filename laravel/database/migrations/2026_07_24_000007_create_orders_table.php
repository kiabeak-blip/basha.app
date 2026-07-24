<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // e.g. BSH-20260724-014
            $table->foreignId('branch_id')->constrained();
            $table->foreignId('server_id')->constrained('users'); // who submitted it
            $table->string('table_or_customer')->nullable();

            $table->enum('status', [
                'placed',
                'received',
                'preparing',
                'ready',
                'served',
                'paid',
                'completed',
                'cancelled',
            ])->default('placed');

            $table->enum('payment_status', ['pending', 'paid'])->default('pending');
            $table->enum('payment_method', ['cash', 'telebirr', 'cbe_birr'])->nullable();

            $table->decimal('estimated_total', 10, 2)->default(0);
            $table->decimal('final_total', 10, 2)->nullable(); // set once all weights confirmed

            $table->timestamp('placed_at')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

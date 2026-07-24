<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // admin: full dashboard access
            // server: takes orders (Flutter phone app)
            // kitchen: preps/weighs items (Flutter tablet app)
            // cashier: handles payments (Flutter tablet app)
            $table->enum('role', ['admin', 'server', 'kitchen', 'cashier'])->default('server')->after('email');
            $table->foreignId('branch_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $table->string('pin_code', 6)->nullable()->after('branch_id'); // quick tablet/phone login
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn(['role', 'pin_code']);
        });
    }
};

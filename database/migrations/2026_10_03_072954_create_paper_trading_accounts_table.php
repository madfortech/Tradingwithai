<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paper_trading_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->decimal('initial_balance', 15, 2)->default(500000.00);
            $table->decimal('available_balance', 15, 2)->default(500000.00);
            $table->decimal('used_balance', 15, 2)->default(0.00);
            $table->decimal('realised_pnl', 15, 2)->default(0.00);
            $table->timestamps();
            $table->unique('user_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paper_trading_accounts');
    }
};

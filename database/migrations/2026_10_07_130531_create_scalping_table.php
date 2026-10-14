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
        Schema::create('scalping', function (Blueprint $table) {
            $table->id();
            $table->string('market', 20);                  // NIFTY / SENSEX
            $table->unsignedInteger('strike');             // 25000 / 82000
            $table->string('option_type', 2);              // CE / PE
            $table->string('timeframe', 20);               // 15D_3M / 3M_5M / 6M_1H / 2Y_1D

            $table->decimal('support', 12, 2)->nullable();
            $table->decimal('resistance', 12, 2)->nullable();
            $table->decimal('sl', 12, 2)->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->boolean('sl_hit')->default(false);
            $table->decimal('resistance_break_pct', 10, 2)->nullable();
            
            $table->index('sl_hit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scalping');
    }
};

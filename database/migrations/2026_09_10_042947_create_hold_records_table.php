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
        Schema::create('hold_records', function (Blueprint $table) {
            $table->id();

            $table->string('type', 20);                    // CE / PE
            $table->string('strike', 50);
            $table->string('expiry', 30);
            $table->string('token', 100)->nullable();
            $table->string('symbol', 100)->nullable();

            $table->date('hold_date');
            $table->date('next_trading_date')->nullable();

            $table->decimal('entry_price', 12, 2)->nullable();
            $table->decimal('next_day_open', 12, 2)->nullable();
            $table->decimal('peak_price', 12, 2)->nullable();
            $table->decimal('final_price', 12, 2)->nullable();

            $table->decimal('peak_gain_pct', 8, 2)->nullable();
            $table->decimal('final_gain_pct', 8, 2)->nullable();

            $table->string('result', 30)->nullable();
            $table->string('tracking', 30)->default('PENDING');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hold_records');
    }
};

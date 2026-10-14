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
        Schema::create('paper_trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('instrument');
            $table->string('symbol');
            $table->string('exchange')->nullable();
            $table->string('token')->nullable();

            $table->enum('side', ['BUY', 'SELL']);

            $table->integer('qty');

            $table->decimal('buy_avg', 15, 2)->nullable();
            $table->dateTime('buy_date')->nullable();

            $table->decimal('sell_avg', 15, 2)->nullable();
            $table->dateTime('sell_date')->nullable();

            $table->decimal('realised_pnl', 15, 2)->default(0);

            $table->enum('status', ['OPEN', 'CLOSED'])
                ->default('OPEN');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paper_trades');
    }
};

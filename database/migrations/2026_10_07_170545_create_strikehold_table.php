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
        Schema::create('strikehold', function (Blueprint $table) {
            $table->id();

            $table->string('market', 20);
            $table->unsignedInteger('strike');
            $table->string('option_type', 2);
            $table->string('expiry', 20)->nullable();
            $table->string('token', 50)->nullable();

            $table->date('hold_date');

            $table->decimal('current_day_price', 12, 2);
            $table->decimal('contract_next_open', 12, 2)->nullable();

            $table->enum('result', ['GOOD', 'LOSS'])->nullable();

            $table->timestamps();

            $table->index([
                'market',
                'strike',
                'option_type',
                'hold_date'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strikehold');
    }
};

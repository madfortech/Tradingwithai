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
        Schema::create('gap_records', function (Blueprint $table) {
            $table->id();

            $table->string('token')->index();
            $table->string('symbol')->nullable();
            $table->string('type', 10)->nullable()->index();// CE / PE
           

            $table->date('gap_date')->index();
            $table->string('interval', 30)->default('FIVE_MINUTE');

            $table->string('gap_type', 20)->index(); // gap_up / gap_down

            $table->decimal('gap_from', 15, 4);
            $table->decimal('gap_to', 15, 4);
            $table->decimal('gap_size', 15, 4);

            $table->string('status', 30)->default('open')->index();
            $table->dateTime('filled_date')->nullable();

            $table->timestamps();

            $table->unique(
                ['token', 'interval', 'gap_date', 'gap_type', 'gap_from', 'gap_to'],
                'gap_records_unique_gap'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gap_records');
    }
};

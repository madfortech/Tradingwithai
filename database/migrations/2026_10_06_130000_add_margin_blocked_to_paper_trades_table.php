<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remember how much margin was blocked when a paper position was opened,
     * so closing it releases exactly the same amount.
     * (Shorts block broker margin, which is more than the premium.)
     */
    public function up(): void
    {
        Schema::table('paper_trades', function (Blueprint $table) {
            $table->decimal('margin_blocked', 15, 2)
                ->nullable()
                ->after('qty');
        });
    }

    public function down(): void
    {
        Schema::table('paper_trades', function (Blueprint $table) {
            $table->dropColumn('margin_blocked');
        });
    }
};

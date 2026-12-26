<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->decimal('amount_usd', 15, 2)->default(0);
            $table->decimal('amount_lbp', 15, 2)->default(0);
        });

        // Preserve any existing expenses.
        DB::table('expenses')
            ->where('currency', 'USD')
            ->update(['amount_usd' => DB::raw('amount')]);

        DB::table('expenses')
            ->where('currency', 'LBP')
            ->update(['amount_lbp' => DB::raw('amount')]);

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['amount', 'currency']);
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['amount_usd', 'amount_lbp']);
        });
    }
};
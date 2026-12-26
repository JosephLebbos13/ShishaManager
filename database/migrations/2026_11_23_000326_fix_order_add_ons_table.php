<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_add_ons', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(0);
        });

        DB::table('order_add_ons')
            ->where('type', 'charcaol')
            ->update(['type' => 'charcoal']);

        Schema::table('order_add_ons', function (Blueprint $table) {
            $table->enum('type', ['charcoal', 'extra_head'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('order_add_ons', function (Blueprint $table) {
            $table->enum('type', ['charcaol', 'extra_head'])->change();
            $table->dropColumn('quantity');
        });
    }
};
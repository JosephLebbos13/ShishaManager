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
        Schema::create('pricings', function (Blueprint $table) {
            $table->id();
            $table->decimal('shisha_price', 12, 2)->default(450000);
            $table->decimal('charcoal_price', 12, 2)->default(100000);
            $table->decimal('extra_head_price', 12, 2)->default(200000);
            $table->decimal('delivery_fee', 12, 2)->default(50000);
            $table->decimal('usd_exchange_rate', 12, 2)->default(90000);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricings');
    }
};

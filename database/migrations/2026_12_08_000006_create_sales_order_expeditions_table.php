<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_order_expeditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained('sales_orders')->cascadeOnDelete();
            $table->foreignId('expedition_id')->constrained('expeditions');
            $table->decimal('calculated_kg_cost', 15, 2)->default(0);
            $table->decimal('calculated_m3_cost', 15, 2)->default(0);
            $table->decimal('selected_cost', 15, 2);
            $table->string('charge_basis');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_order_expeditions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0517_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('sku_code');
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->date('next_delivery')->nullable();
            $table->date('contract_until')->nullable();
            $table->string('warehouse_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0517_supply');
    }
};

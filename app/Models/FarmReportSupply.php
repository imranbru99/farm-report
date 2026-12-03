<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmReportSupply extends Model
{
    protected $table = 'b0517_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'next_delivery', 'contract_until', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}

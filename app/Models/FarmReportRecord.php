<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmReportRecord extends Model
{
    protected $table = 'b0517_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'money_amount', 'tax_amount', 'balance_due'];

    protected $casts = ['irrigated' => 'boolean', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmReportCash extends Model
{
    protected $table = 'b0517_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'net_amount', 'method_name', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}

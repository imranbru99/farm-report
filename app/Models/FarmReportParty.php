<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmReportParty extends Model
{
    protected $table = 'b0517_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'window_end', 'condition_note', 'renewal_on'];

    protected $casts = ['credit_ok' => 'boolean', 'window_end' => 'datetime', 'renewal_on' => 'date'];
}

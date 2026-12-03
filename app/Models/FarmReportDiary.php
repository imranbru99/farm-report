<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmReportDiary extends Model
{
    protected $table = 'b0517_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'closed_flag', 'public_flag', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}

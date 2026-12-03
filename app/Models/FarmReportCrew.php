<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmReportCrew extends Model
{
    protected $table = 'b0517_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'active_crew', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}

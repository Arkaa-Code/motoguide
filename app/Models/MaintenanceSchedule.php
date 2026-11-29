<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceSchedule extends Model
{
    protected $fillable = [
        'motorcycle_id', 'item_name', 'interval_km', 'interval_months',
        'last_service_km', 'last_service_date',
    ];

    protected $casts = [
        'last_service_date' => 'date',
    ];

    public function motorcycle()
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
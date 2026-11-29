<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceHistory extends Model
{
    protected $fillable = [
        'motorcycle_id', 'service_date', 'km', 'service_type', 'replaced_parts', 'cost',
    ];

    protected $casts = [
        'service_date' => 'date',
    ];

    public function motorcycle()
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
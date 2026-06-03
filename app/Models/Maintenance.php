<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'vehicle_id', 'type', 'description', 'cout', 'date_entree', 'date_sortie_prevue'
    ];

    protected $casts = [
        'date_entree' => 'date',
        'date_sortie_prevue' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}

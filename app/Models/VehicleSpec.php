<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleSpec extends Model
{
    protected $fillable = [
        'vehicle_id', 'puissance', 'consommation', 'transmission', 
        'volume_coffre', 'motorisation'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'vehicle_id', 'customer_id', 'prix_final', 'date_transaction', 'mode_paiement', 'statut'
    ];

    protected $casts = [
        'date_transaction' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }
}

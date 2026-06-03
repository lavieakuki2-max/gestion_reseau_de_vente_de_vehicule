<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'vehicle_id', 'customer_id', 'user_id', 'date_debut', 'date_fin',
        'kilometrage_depart', 'kilometrage_retour', 'total_ht', 'prix_total', 'tva', 'statut_paiement', 'statut'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }
}

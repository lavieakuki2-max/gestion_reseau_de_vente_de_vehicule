<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'category_id', 'marque', 'modele', 'annee', 'immatriculation',
        'prix_vente', 'prix_location', 'statut', 'est_neuf', 'image_principale', 'images'
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function spec()
    {
        return $this->hasOne(VehicleSpec::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}

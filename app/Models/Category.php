<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nom', 'slug', 'icone', 'description'];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}

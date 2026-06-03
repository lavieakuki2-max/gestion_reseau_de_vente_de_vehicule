<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'payable_id', 'payable_type', 'montant', 'reference_transaction', 'gateway'
    ];

    public function payable()
    {
        return $this->morphTo();
    }
}

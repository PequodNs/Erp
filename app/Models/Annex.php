<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annex extends Model
{
    protected $fillable = [
        'contract_id',
        'description',
        'date'
    ];

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }
}

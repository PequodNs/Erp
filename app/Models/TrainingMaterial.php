<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingMaterial extends Model
{
    protected $fillable = [
        'training_id',
        'title',
        'content',
        'end_date'
    ];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}

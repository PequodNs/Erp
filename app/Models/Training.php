<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date'
    ];

    public function trainingMaterials()
    {
        return $this->hasMany(TrainingMaterial::class);
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_training', 'training_id', 'employee_id');
    }
}

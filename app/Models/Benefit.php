<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Benefit extends Model
{
    protected $fillable = [
        'name',
        'description'
    ];

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_benefit', 'benefit_id', 'employee_id');
    }
}

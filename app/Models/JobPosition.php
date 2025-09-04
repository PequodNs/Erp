<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPosition extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_position';
    
    protected $fillable = [
        'name_position',
        'description'
    ];

    public function getRouteKeyName()
    {
        return 'id_position';
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'id_position');
    }
}
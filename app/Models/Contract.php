<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $table = 'contracts';
    protected $primaryKey = 'id_contract';

    protected $fillable = [
        'contract_type',
        'start_date',
        'end_date',
        'base_salary',
        'state'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'id_contract');
    }
}

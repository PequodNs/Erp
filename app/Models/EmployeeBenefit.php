<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeBenefit extends Model
{
    protected $table = 'employee_benefit';

    protected $fillable = [
        'employee_id',
        'benefit_id'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function benefits()
    {
        return $this->belongsToMany(Benefit::class, 'employee_benefit', 'employee_id', 'benefit_id');
    }
}

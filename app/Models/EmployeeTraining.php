<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTraining extends Model
{
    protected $table = 'employee_training';

    protected $fillable = [
        'employee_id',
        'training_id',
        'title',
        'content',
        'end_date'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function training()
    {
        return $this->belongsTo(Training::class, 'training_id');
    }
}

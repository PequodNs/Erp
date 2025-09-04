<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeInformation extends Model
{
    protected $table = 'income_informations';
    protected $fillable = [
        'employee_id',
        'delivery_date',
        'content'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}

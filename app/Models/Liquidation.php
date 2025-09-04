<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Liquidation extends Model
{
    protected $table = 'liquidations';
    protected $primaryKey = 'id_settlement';

    protected $fillable = [
        'id_employee',
        'month',
        'year',
        'gross_salary',
        'discounts',
        'net_salary'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'id_employee');
    }
}

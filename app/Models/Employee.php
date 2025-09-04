<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id_employee';

    protected $fillable = [
        'rut',
        'first_name',
        'second_name',
        'admission_date',
        'id_position',
        'id_contract'
    ];


    public function jobposition()
    {
        return $this->belongsTo(JobPosition::class, 'id_position');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'id_contract');
    }

    public function liquidations()
    {
        return $this->hasMany(Liquidation::class, 'id_employee');
    }

    public function benefits()
    {
        return $this->belongsToMany(Benefit::class, 'employee_benefit', 'employee_id', 'benefit_id');
    }

    public function trainings()
    {
        return $this->belongsToMany(Training::class, 'employee_training', 'employee_id', 'training_id');
    }

    public function incomeInformations()
    {
        return $this->hasMany(IncomeInformation::class, 'employee_id');
    }

    public function communications()
    {
        return $this->hasMany(Communication::class, 'employee_id');
    }

    public function settlements()
    {
        return $this->hasMany(Settlement::class, 'employee_id');
    }
}

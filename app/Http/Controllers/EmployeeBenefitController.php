<?php

namespace App\Http\Controllers;

use App\Models\EmployeeBenefit;
use App\Models\Employee;
use App\Models\Benefit;
use Illuminate\Http\Request;

class EmployeeBenefitController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::all();
        $benefits = Benefit::all();

        $selectedEmployee = null;
        $employeeBenefits = collect();

        if ($request->has('employee_id')){
            $selectedEmployee = Employee::where('id_employee', $request->employee_id)->first();
            if ($selectedEmployee) {
                $employeeBenefits = $selectedEmployee->benefits()->get();
            }
        }

        return view('assign_employee_benefits', compact('employees', 'benefits', 'selectedEmployee', 'employeeBenefits'));
    }

    public function create()
    {
        $employees = Employee::all();
        $benefits = Benefit::all();
        return view('employee_benefits.create', compact('employees', 'benefits'));
    }

    public function store(Request $request)
    {
            $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'benefit_id' => 'required|exists:benefits,id', 
        ]);

        // Evitar duplicados
        $exists = EmployeeBenefit::where('employee_id', $request->employee_id)
            ->where('benefit_id', $request->benefit_id)
            ->exists();

        if (!$exists) {
            EmployeeBenefit::create([
                'employee_id' => $request->employee_id,
                'benefit_id' => $request->benefit_id,
            ]);
        }

        return redirect()->route('employee_benefits.index', ['employee_id' => $request->employee_id])
                        ->with('success', 'Beneficio asignado correctamente.');
    }

    public function show(EmployeeBenefit $employeeBenefit)
    {
        $employeeBenefit->load(['employee', 'benefit']);
        return view('employee_benefits.show', compact('employeeBenefit'));
    }

    public function edit(EmployeeBenefit $employeeBenefit)
    {
        $employees = Employee::all();
        $benefits = Benefit::all();
        return view('employee_benefits.edit', compact('employeeBenefit', 'employees', 'benefits'));
    }

    public function update(Request $request, EmployeeBenefit $employeeBenefit)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'benefit_id' => 'required|exists:benefits,id',

        ]);

        $employeeBenefit->update($request->all());

        return redirect()->route('employee_benefits.index')
                         ->with('success', 'Employee benefit updated successfully.');
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'benefit_id' => 'required|exists:benefits,id', 
        ]);

        EmployeeBenefit::where('employee_id', $request->employee_id)
            ->where('benefit_id', $request->benefit_id)
            ->delete();

        return redirect()->route('employee_benefits.index', ['employee_id' => $request->employee_id])
                        ->with('success', 'Beneficio eliminado correctamente.');
    }
}

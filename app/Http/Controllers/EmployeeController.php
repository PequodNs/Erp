<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\JobPosition;
use App\Models\Contract;
use App\Models\Training;


class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['jobPosition', 'contract'])
                    ->orderBy('admission_date', 'desc')
                    ->paginate(10);
    }

    public function create()
    {
        $positions = JobPosition::all();
        $contracts = Contract::all();
        return view('employees.create', compact('positions', 'contracts'));
    }
    
    public function indexHR()
    {
        $employees = Employee::with(['jobposition', 'contract'])
                    ->orderBy('admission_date', 'desc')
                    ->paginate(10);
        
        return view('indexHR', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rut' => 'required|unique:employees',
            'first_name' => 'required',
            'second_name' => 'required',
            'admission_date' => 'required|date',
            'id_position' => 'required|exists:job_positions,id_position',
            'id_contract' => 'required|exists:contracts,id_contract',
        ]);

        Employee::create($request->all());

        return redirect()->route('indexHR')->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $positions = JobPosition::all();
        $contracts = Contract::all();
        return view('employees.edit', compact('employee', 'positions', 'contracts'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'rut' => 'required|unique:employees,rut,' . $employee->id_employee . ',id_employee',
            'first_name' => 'required',
            'second_name' => 'required',
            'admission_date' => 'required|date',
            'id_position' => 'required|exists:job_positions,id_position',
            'id_contract' => 'required|exists:contracts,id_contract',
        ]);

        $employee->update($request->all());

        return redirect()->route('indexHR')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('indexHR')->with('success', 'Employee deleted successfully.');
    }
}

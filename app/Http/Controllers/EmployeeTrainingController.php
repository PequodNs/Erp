<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeTraining;
use App\Models\Training;
use App\Models\Employee;


class EmployeeTrainingController extends Controller
{
    public function index()
    {
        $employeeTrainings = EmployeeTraining::with(['employee', 'training'])->get();
        return view('employee_trainings.index', compact('employeeTrainings'));
    }

    public function create()
    {
        $employees = Employee::all();
        $trainings = Training::all();
        return view('employee_trainings.create', compact('employees', 'trainings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'training_id' => 'required|exists:trainings,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'end_date' => 'required|date',
        ]);

        EmployeeTraining::create($request->all());

        return redirect()->route('employee_trainings.index')
                         ->with('success', 'Employee training assigned successfully.');
    }

    public function show(EmployeeTraining $employeeTraining)
    {
        $employeeTraining->load(['employee', 'training']);
        return view('employee_trainings.show', compact('employeeTraining'));
    }

    public function edit(EmployeeTraining $employeeTraining)
    {
        $employees = Employee::all();
        $trainings = Training::all();
        return view('employee_training.edit', compact('employeeTraining', 'employees', 'trainings'));
    }

    public function update(Request $request, EmployeeTraining $employeeTraining)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'training_id' => 'required|exists:trainings,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'end_date' => 'required|date',
        ]);

        $employeeTraining->update($request->all());

        return redirect()->route('employee_trainings.index')
                         ->with('success', 'Employee training updated successfully.');
    }

    public function destroy(EmployeeTraining $employeeTraining)
    {
        $employeeTraining->delete();

        return redirect()->route('employee_trainings.index')
                         ->with('success', 'Employee training removed successfully.');
    }


    public function storeAssignedEmployees(Request $request, $id)
    {
        $training = Training::findOrFail($id);
        $employeeIds = $request->input('employees', []);

        foreach ($employeeIds as $employeeId) {
            EmployeeTraining::firstOrCreate([
                'employee_id' => $employeeId,
                'training_id' => $training->id
            ]);
        }

        return redirect()->route('trainings.index')->with('success', 'Empleados asignados correctamente.');
    }

}

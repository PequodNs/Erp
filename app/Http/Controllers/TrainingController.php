<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Training;
use App\Models\Employee;



class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::with('trainingMaterials')->get();
        return view('trainings.index', compact('trainings'));
    }

    public function create()
    {
        return view('trainings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        Training::create($request->all());

        return redirect()->route('trainings.index')
                         ->with('success', 'Training created successfully.');
    }

    public function show(Training $training)
    {
        $training->load('trainingMaterials');
        return view('trainings.show', compact('training'));
    }

    public function edit(Training $training)
    {
        return view('trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $training->update($request->all());

        return redirect()->route('trainings.index')
                         ->with('success', 'Training updated successfully.');
    }

    public function destroy(Training $training)
    {
        $training->delete();

        return redirect()->route('itrainings.index')
                         ->with('success', 'Training deleted successfully.');
    }
    public function assignEmployees($id)
{
    $training = Training::findOrFail($id);
    $employees = Employee::all(); 

    return view('assign_employees', compact('training', 'employees'));
}
public function storeAssignedEmployees(Request $request, $id)
{
    $training = Training::findOrFail($id);
    $employeeIds = $request->input('employees', []);

    foreach ($employeeIds as $employeeId) {
        $training->employees()->syncWithoutDetaching([$employeeId]);
    }

    return redirect()->route('trainings.index')->with('success', 'Empleados asignados correctamente.');
}

}

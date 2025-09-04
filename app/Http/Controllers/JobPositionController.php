<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use App\Models\Employee;

use Illuminate\Http\Request;

class JobPositionController extends Controller
{
    public function index()
    {
        $jobPositions = JobPosition::all();
        return view('job_positions.index', compact('jobPositions'));
    }
    
        public function indexHR()
    {
        $employees = Employee::with(['job_position', 'contract'])
                    ->orderBy('admission_date', 'desc')
                    ->paginate(10);
        
        return view('indexHR', compact('employees'));
    }


    public function create()
    {
        return view('job_positions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_position' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        JobPosition::create($request->all());

        return redirect()->route('indexHR')
                         ->with('success', 'Job position created successfully.');
    }

    public function show(JobPosition $jobPosition)
    {
        return view('job_positions.show', compact('jobPosition'));
    }

    public function edit(JobPosition $jobPosition)
    {
        $allPositions = JobPosition::all();
        return view('job_positions.edit', compact('jobPosition', 'allPositions'));
    }

    public function update(Request $request, JobPosition $jobPosition)
    {
        $request->validate([
        'name_position' => 'nullable|string|max:255',
        'id_position' => 'nullable|exists:job_positions,id_position',
        'description' => 'nullable|string',
    ]);

    // Si selecciona otro puesto existente
    if ($request->filled('id_position') && $request->id_position != $jobPosition->id_position) {
        // Puedes redirigir a ese puesto o hacer otra acción, por ejemplo:
        return redirect()->route('edit_job_positions', ['job_position' => $request->id_position])
                         ->with('info', 'Redirigido al puesto seleccionado.');
    }

    // Si ingresa un nuevo nombre
    if ($request->filled('name_position')) {
        $jobPosition->name_position = $request->name_position;
    }

    $jobPosition->description = $request->description;
    $jobPosition->save();

    return redirect()->route('indexHR')->with('success', 'Puesto actualizado correctamente.');
    }

    public function destroy(JobPosition $jobPosition)
    {
        $jobPosition->delete();

        return redirect()->route('indexHR')->with('success', 'Job position deleted successfully.');
    }
}
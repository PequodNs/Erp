<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Communication;
use App\Models\Employee;



class CommunicationController extends Controller
{
    public function index()
    {
        $communications = Communication::with('employee')->get();
        return view('communications.index', compact('communications'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('communications.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'type' => 'required|string|max:255',
            'message' => 'required|string',
            'date' => 'required|date',
        ]);

        Communication::create($request->all());

        return redirect()->route('communications.index')
                         ->with('success', 'Communication created successfully.');
    }

    public function show(Communication $communication)
    {
        $communication->load('employee');
        return view('communications.show', compact('communication'));
    }
        public function edit(Communication $communication)
        {
            $employees = Employee::all(); // por si también necesitas mostrar el empleado
            $types = ['Aviso', 'Alerta', 'Recordatorio', 'Mensaje']; // los tipos posibles

            return view('communications.edit', compact('communication', 'employees', 'types'));
        }


    public function update(Request $request, Communication $communication)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'type' => 'required|string|max:255',
            'message' => 'required|string',
            'date' => 'required|date',
        ]);

        $communication->update($request->all());

        return redirect()->route('communications.index')
                         ->with('success', 'Communication updated successfully.');
    }

    public function destroy(Communication $communication)
    {
        $communication->delete();

        return redirect()->route('communications.index')
                         ->with('success', 'Communication deleted successfully.');
    }
}

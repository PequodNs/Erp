<?php

namespace App\Http\Controllers;

use App\Models\Settlement;
use App\Models\Employee;
use Illuminate\Http\Request;

class SettlementController extends Controller
{
    public function index()
    {
        $settlements = Settlement::with('employee')->get();
        return view('settlements.index', compact('settlements'));
    }

    public function create()
    {
       $employees = \App\Models\Employee::all();
        return view('settlements.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0',
        ]);

        Settlement::create($request->all());

        return redirect()->route('settlements.index')
                         ->with('success', 'Settlement created successfully.');
    }

    public function show(Settlement $settlement)
    {
        $settlement->load('employee');
        return view('settlements.show', compact('settlement'));
    }

    public function edit(Settlement $settlement)
    {
        $employees = Employee::all();
        return view('settlements.edit', compact('settlement', 'employees'));
    }

    public function update(Request $request, Settlement $settlement)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0',
        ]);

        $settlement->update($request->all());

        return redirect()->route('settlements.index')
                         ->with('success', 'Settlement updated successfully.');
    }

    public function destroy(Settlement $settlement)
    {
        $settlement->delete();

        return redirect()->route('settlements.index')
                         ->with('success', 'Settlement deleted successfully.');
    }
}

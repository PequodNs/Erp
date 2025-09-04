<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::all();
        return view('contracts.index', compact('contracts'));
    }
    public function indexHR()
{
    $employees = Employee::with(['jobPosition', 'contract'])
                         ->orderBy('admission_date', 'desc')
                         ->paginate(10);

    return view('employees.index_hr', compact('employees'));
}


    public function create()
    {
        return view('contracts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'contract_type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'base_salary' => 'required|numeric|min:0',
            'state' => 'required|string|max:100',
        ]);

        Contract::create($request->all());

        return redirect()->route('contracts.index')
                         ->with('success', 'Contract created successfully.');
    }

    public function show(Contract $contract)
    {
        return view('contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        return view('contracts.edit', compact('contract'));
    }

    public function update(Request $request, Contract $contract)
    {
        $request->validate([
            'contract_type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'base_salary' => 'required|numeric|min:0',
            'state' => 'required|string|max:100',
        ]);

        $contract->update($request->all());

        return redirect()->route('contracts.index')
                         ->with('success', 'Contract updated successfully.');
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();

        return redirect()->route('contracts.index')
                         ->with('success', 'Contract deleted successfully.');
    }
}

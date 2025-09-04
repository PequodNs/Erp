<?php

namespace App\Http\Controllers;
use App\Models\IncomeInformation;
use App\Models\Employee;


use Illuminate\Http\Request;

class IncomeInformationController extends Controller 
{
    public function index() 
    {
        $incomeInformations = IncomeInformation::with('employee')->get();
        return view('income_informations.index', compact('incomeInformations'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('income_informations.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'delivery_date' => 'required|date',
            'content' => 'required|string',
        ]);

        IncomeInformation::create($request->all());

        return redirect()->route('income_informations.index')
                         ->with('success', 'Income information created successfully.');
    }

    public function show(IncomeInformation $incomeInformation)
    {
        $incomeInformation->load('employee');
        return view('income_informations.show', compact('incomeInformation'));
    }

    public function edit(IncomeInformation $incomeInformation)
    {
        $employees = Employee::all();
        return view('income_informations.edit', compact('incomeInformation', 'employees'));
    }

    public function update(Request $request, IncomeInformation $incomeInformation)
    {
        
        $request->validate([
            'employee_id' => 'required|exists:employees,id_employee',
            'delivery_date' => 'required|date',
            'content' => 'required|string',
        ]);

        $incomeInformation->update($request->all());

        return redirect()->route('income_informations.index')
                         ->with('success', 'Income information updated successfully.');
    }

    public function destroy(IncomeInformation $incomeInformation)
    {
        $incomeInformation->delete();

        return redirect()->route('income_informations.index')
                         ->with('success', 'Income information deleted successfully.');
    }
}

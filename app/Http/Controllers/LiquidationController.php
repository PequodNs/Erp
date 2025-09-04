<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Liquidation;
use Illuminate\Http\Request;

class LiquidationController extends Controller
{
    public function index()
    {
        $liquidations = Liquidation::with('employee')->get();
        return view('liquidations.index', compact('liquidations'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('liquidations.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_employee' => 'required|exists:employees,id_employee',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000',
            'gross_salary' => 'required|numeric|min:0',
            'discounts' => 'required|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
        ]);

        Liquidation::create($request->all());

        return redirect()->route('liquidations.index')
                         ->with('success', 'Liquidation created successfully.');
    }

    public function show(Liquidation $liquidation)
    {
        $liquidation->load('employee');
        return view('liquidations.show', compact('liquidation'));
    }

    public function edit(Liquidation $liquidation)
    {
        $employees = Employee::all();
        return view('liquidations.edit', compact('liquidation', 'employees'));
    }

    public function update(Request $request, Liquidation $liquidation)
    {
        $request->validate([
            'id_employee' => 'required|exists:employees,id_employee',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000',
            'gross_salary' => 'required|numeric|min:0',
            'discounts' => 'required|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
        ]);

        $liquidation->update($request->all());

        return redirect()->route('liquidations.index')
                         ->with('success', 'Liquidation updated successfully.');
    }

    public function destroy(Liquidation $liquidation)
    {
        $liquidation->delete();

        return redirect()->route('liquidations.index')
                         ->with('success', 'Liquidation deleted successfully.');
    }
}

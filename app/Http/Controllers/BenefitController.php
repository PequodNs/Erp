<?php

namespace App\Http\Controllers;

use App\Models\Benefit;
use Illuminate\Http\Request;

class BenefitController extends Controller
{
    public function index()
    {
        $benefits = Benefit::all();
        return view('benefits.index', compact('benefits'));
    }

    public function create()
    {
        return view('benefits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Benefit::create($request->all());

        return redirect()->route('benefits.index')
                         ->with('success', 'Benefit created successfully.');
    }

    public function show(Benefit $benefit)
    {
        return view('benefits.show', compact('benefit'));
    }

    public function edit(Benefit $benefit)
    {
        return view('benefits.edit', compact('benefit'));
    }

    public function update(Request $request, Benefit $benefit)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $benefit->update($request->all());

        return redirect()->route('benefits.index')
                         ->with('success', 'Benefit updated successfully.');
    }

    public function destroy(Benefit $benefit)
    {
        $benefit->delete();

        return redirect()->route('benefits.index')
                         ->with('success', 'Benefit deleted successfully.');
    }
}

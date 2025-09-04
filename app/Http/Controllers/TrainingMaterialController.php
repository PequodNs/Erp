<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrainingMaterialController extends Controller
{
    public function index()
    {
        $materials = TrainingMaterial::with('training')->get();
        return view('training_materials.index', compact('materials'));
    }

    public function create()
    {
        $trainings = Training::all();
        return view('training_materials.create', compact('trainings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'training_id' => 'required|exists:trainings,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'end_date' => 'required|date',
        ]);

        TrainingMaterial::create($request->all());

        return redirect()->route('training_materials.index')
                         ->with('success', 'Training material created successfully.');
    }

    public function show(TrainingMaterial $trainingMaterial)
    {
        $trainingMaterial->load('training');
        return view('training_materials.show', compact('trainingMaterial'));
    }

    public function edit(TrainingMaterial $trainingMaterial)
    {
        $trainings = Training::all();
        return view('training_materials.edit', compact('trainingMaterial', 'trainings'));
    }

    public function update(Request $request, TrainingMaterial $trainingMaterial)
    {
        $request->validate([
            'training_id' => 'required|exists:trainings,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'end_date' => 'required|date',
        ]);

        $trainingMaterial->update($request->all());

        return redirect()->route('training_materials.index')
                         ->with('success', 'Training material updated successfully.');
    }

    public function destroy(TrainingMaterial $trainingMaterial)
    {
        $trainingMaterial->delete();

        return redirect()->route('training_materials.index')
                         ->with('success', 'Training material deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;


use App\Models\Contract;
use App\Models\Annex;
use Illuminate\Http\Request;

class AnnexController extends Controller
{
    public function index()
    {
        $annexes = Annex::with('contract')->get();
        return view('annexes.index', compact('annexes'));
    }

    public function create()
    {
         $contracts = Contract::all();
        return view('annexes.create', compact('contracts'));  
    }

    public function store(Request $request)
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id_contract',
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        Annex::create($request->all());

        return redirect()->route('annexes.index')
                         ->with('success', 'Annex created successfully.');
    }

    public function show(Annex $annex)
    {
        $annex->load('contract');
        return view('annexes.show', compact('annex'));
    }

    public function edit(Annex $annex)
    {
        $contracts = Contract::all();
        return view('annexes.edit', compact('annex', 'contracts'));
    }

    public function update(Request $request, Annex $annex)
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id_contract',
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        $annex->update($request->all());

        return redirect()->route('annexes.index')
                         ->with('success', 'Annex updated successfully.');
    }

    public function destroy(Annex $annex)
    {
        $annex->delete();

        return redirect()->route('annexes.index')
                         ->with('success', 'Annex deleted successfully.');
    }
}

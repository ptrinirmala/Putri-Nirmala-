<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalExit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class AnimalExitController extends Controller
{
    public function show($id)
{
    $exit = AnimalExit::findOrFail($id);
    return view('animal_exits.show', compact('exit'));
}

    public function index()
    {
        $exits = AnimalExit::with('animal')->latest()->paginate(10);
        return view('animal_exits.index', compact('exits'));
    }

    public function create()
    {
        $animals = Animal::all();
        return view('animal_exits.create', compact('animals'));
    }

    public function store(Request $request)
{
    $request->validate([
        'animal_id' => 'required|exists:animals,id',
        'exit_date' => 'required|date',
        'destination' => 'required|string',
        'condition' => 'nullable|string',
        'reason' => 'required|string',
        'notes' => 'nullable|string'
    ]);

    AnimalExit::create($request->all());
    return redirect()->route('animal_exits.index')->with('success', 'Data keluar berhasil ditambahkan.');
}


    public function destroy(AnimalExit $animalExit)
    {
        $animalExit->delete();
        return redirect()->route('animal_exits.index')->with('success', 'Data keluar dihapus.');
    }
public function edit($id)
{
    $exit = AnimalExit::findOrFail($id); // gunakan variabel $exit, bukan $entry
    $animals = Animal::all(); // ini diperlukan untuk dropdown

    return view('animal_exits.edit', compact('exit', 'animals'));
}


public function exportPdf()
{
    $exits = AnimalExit::with('animal')->get();

    $pdf = PDF::loadView('animal_exits.pdf', compact('exits'));

    return $pdf->download('data-hewan-keluar.pdf');
}

    
}

<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AnimalController extends Controller
{
    public function index()
    {
        $animals = Animal::latest()->paginate(10);
        return view('animals.index', compact('animals'));
    }

    public function create()
    {
        return view('animals.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'species' => 'required',
            'jenis' => 'required',
            'photo' => 'nullable|image',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        Animal::create($data);

        return redirect()->route('animals.index')->with('success', 'Hewan berhasil ditambahkan.');
    }

    public function show(Animal $animal)
    {
        return view('animals.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        return view('animals.edit', compact('animal'));
    }

    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name'   => 'required|string|max:255',
        'species'=> 'required|string|max:255',
        'jenis'  => 'required|string|max:255',
    ]);

    $animal = Animal::findOrFail($id);
    $animal->update($validated);

    return redirect()->route('animals.index')
                    ->with('success', 'Data hewan berhasil diperbarui.');
}

    public function destroy(Animal $animal)
    {
        $animal->delete();
        return redirect()->route('animals.index')->with('success', 'Data hewan dihapus.');
    }

public function history($id)
{
    $animal = Animal::findOrFail($id);

    $entries = $animal->entries()->select('entry_date as date', 'origin as location', 'information', 'notes')
                    ->get()
                    ->map(function ($item) {
                        $item->type = 'Masuk';
                        return $item;
                    });

    $exits = $animal->exits()->select('exit_date as date', 'destination as location', 'status as condition', 'notes')
                    ->get()
                    ->map(function ($item) {
                        $item->type = 'Keluar';
                        return $item;
                    });

    $history = $entries->merge($exits)->sortBy('date');

    return view('animals.history', compact('animal', 'history'));
}

public function exportPdf()
{
     $animals = Animal::all();

    // Aktifkan opsi agar DomPDF bisa render base64 image
    PDF::setOptions([
        'isRemoteEnabled' => true,
        'isHtml5ParserEnabled' => true
    ]);

    $pdf = PDF::loadView('animals.pdf', compact('animals')) // pastikan view baru animals.pdf
        ->setPaper('A4', 'landscape');

    return $pdf->download('data-hewan.pdf');
}


}

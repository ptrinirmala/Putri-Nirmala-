<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalExit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class AnimalExitController extends Controller
{
    // Tampilkan list data hewan keluar
    public function index()
    {
        $exits = AnimalExit::with('animal')->latest()->paginate(10);
        return view('animal_exits.index', compact('exits'));
    }

    // Form tambah data hewan keluar
    public function create()
    {
        $animals = Animal::all();
        return view('animal_exits.create', compact('animals'));
    }

    // Simpan data hewan keluar
    public function store(Request $request)
    {
        $request->validate([
            'animal_id' => 'required|exists:animals,id',
            'exit_date' => 'required|date',
            'destination' => 'required|string',
            'condition' => 'nullable|string',
            'reason' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'documentation' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->only(['animal_id', 'exit_date', 'destination', 'condition', 'reason', 'jumlah']);

        // Upload file dokumentasi jika ada
        if ($request->hasFile('documentation')) {
            $data['documentation'] = $request->file('documentation')->store('documentations', 'public');
        }

        AnimalExit::create($data);

        return redirect()->route('animal_exits.index')->with('success', 'Data keluar berhasil ditambahkan.');
    }

    // Tampilkan detail data
    public function show($id)
    {
        $exit = AnimalExit::with('animal')->findOrFail($id);
        return view('animal_exits.show', compact('exit'));
    }

    // Form edit data
    public function edit($id)
    {
        $exit = AnimalExit::findOrFail($id);
        $animals = Animal::all();
        return view('animal_exits.edit', compact('exit', 'animals'));
    }

    // Update data
    public function update(Request $request, AnimalExit $animalExit)
    {
        $request->validate([
            'animal_id' => 'required|exists:animals,id',
            'exit_date' => 'required|date',
            'destination' => 'required|string',
            'condition' => 'nullable|string',
            'jumlah' => 'required|integer|min:1',
            'documentation' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = $request->only(['animal_id', 'exit_date', 'destination', 'condition',  'jumlah']);

        // Upload file dokumentasi baru dan hapus file lama jika ada
        if ($request->hasFile('documentation')) {
            if ($animalExit->documentation && Storage::disk('public')->exists($animalExit->documentation)) {
                Storage::disk('public')->delete($animalExit->documentation);
            }
            $data['documentation'] = $request->file('documentation')->store('documentations', 'public');
        } else {
            // Kalau tidak upload baru, tetap simpan file lama
            $data['documentation'] = $animalExit->documentation;
        }

        $animalExit->update($data);

        return redirect()->route('animal_exits.index')->with('success', 'Data keluar berhasil diperbarui.');
    }

    // Hapus data beserta file dokumentasi
    public function destroy(AnimalExit $animalExit)
    {
        if ($animalExit->documentation && Storage::disk('public')->exists($animalExit->documentation)) {
            Storage::disk('public')->delete($animalExit->documentation);
        }
        $animalExit->delete();

        return redirect()->route('animal_exits.index')->with('success', 'Data keluar berhasil dihapus.');
    }

   // Export data ke PDF
public function exportPdf()
{
    $exits = AnimalExit::with('animal')->get();

    // Konversi dokumentasi jadi Base64
    foreach ($exits as $exit) {
        if ($exit->documentation && Storage::disk('public')->exists($exit->documentation)) {
            $filePath = storage_path('app/public/' . $exit->documentation);
            $type = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $data = file_get_contents($filePath);
            $exit->documentation_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $exit->documentation_base64 = null;
        }
    }

    // Aktifkan opsi agar DomPDF bisa render base64 image
    PDF::setOptions([
    'isRemoteEnabled' => true,
    'isHtml5ParserEnabled' => true
]);

    $pdf = PDF::loadView('animal_exits.pdf', compact('exits'))
        ->setPaper('A4', 'landscape');

    return $pdf->download('data-hewan-keluar.pdf');
}

}

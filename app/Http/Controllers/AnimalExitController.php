<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalExit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class AnimalExitController extends Controller
{
    
    // Tampilkan list data hewan keluar// Tampilkan list data hewan keluar
public function index(Request $request)
{
    $search = $request->input('search');

    $exits = AnimalExit::with('animal')
        ->when($search, function ($query, $search) {
            $query->whereHas('animal', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->orWhere('destination', 'like', "%{$search}%")   // cari berdasarkan tujuan
            ->orWhere('description', 'like', "%{$search}%");  // cari di keterangan
        })
        ->paginate(10);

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
        'destination' => 'required|string|max:255',
        'keterangan' => 'nullable|string|max:255',
        'jumlah' => 'required|integer|min:1',
        'documentation' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    // Upload dokumentasi kalau ada
    $path = null;
    if ($request->hasFile('documentation')) {
        $path = $request->file('documentation')->store('animal_exits', 'public');
    }

    // Simpan data hewan keluar
    $exit = new AnimalExit();
    $exit->animal_id = $request->animal_id;
    $exit->exit_date = $request->exit_date;
    $exit->destination = $request->destination;
    $exit->keterangan = $request->keterangan;
    $exit->jumlah = $request->jumlah;
    $exit->documentation = $path;
    $exit->save();

    // Update stok jumlah hewan di tabel animals
    $animal = Animal::find($request->animal_id);
    if ($animal) {
        // Pastikan tidak minus
        $animal->jumlah = max(0, $animal->jumlah - $request->jumlah);
        $animal->save();
    }

    return redirect()->route('animal_exits.index')->with('success', 'Data hewan keluar berhasil disimpan dan jumlah diperbarui.');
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

public function update(Request $request, AnimalExit $animalExit)
{
    $request->validate([
        'animal_id' => 'required|exists:animals,id',
        'exit_date' => 'required|date',
        'destination' => 'required|string',
        'keterangan' => 'nullable|string',
        'jumlah' => 'required|integer|min:1',
        'documentation' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $data = $request->only(['animal_id', 'exit_date', 'destination', 'keterangan', 'jumlah']);

    if ($request->hasFile('documentation')) {
        if ($animalExit->documentation && Storage::disk('public')->exists($animalExit->documentation)) {
            Storage::disk('public')->delete($animalExit->documentation);
        }
        $data['documentation'] = $request->file('documentation')->store('documentations', 'public');
    } else {
        $data['documentation'] = $animalExit->documentation;
    }

    // Kembalikan jumlah lama
    $oldAnimal = Animal::findOrFail($animalExit->animal_id);
    $oldAnimal->jumlah += $animalExit->jumlah;
    $oldAnimal->save();

    // Update exit data
    $animalExit->update($data);

    // Kurangi jumlah baru
    $newAnimal = Animal::findOrFail($request->animal_id);
    $newAnimal->jumlah = max(0, $newAnimal->jumlah - $request->jumlah);
    $newAnimal->save();

    return redirect()->route('animal_exits.index')->with('success', 'Data keluar berhasil diperbarui.');
}


    // Hapus data beserta file dokumentasi
    public function destroy(AnimalExit $animalExit)
{
    // Kembalikan stok
    $animal = Animal::findOrFail($animalExit->animal_id);
    $animal->jumlah += $animalExit->jumlah;
    $animal->save();

    // Hapus file dokumentasi jika ada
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

    $pdf = PDF::loadView('animal_exits.pdf', [
    'entries' => $exits   // ubah key jadi entries
])->setPaper('A4', 'landscape');

    return $pdf->download('data-hewan-keluar.pdf');
}

}

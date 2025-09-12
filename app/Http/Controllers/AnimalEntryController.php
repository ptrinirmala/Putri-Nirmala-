<?php

namespace App\Http\Controllers;

use App\Models\AnimalEntry;
use App\Models\Animal;
use App\Http\Requests\AnimalEntryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class AnimalEntryController extends Controller
{
    // Form input data hewan masuk
    public function create()
    {
        $animals = Animal::all();
        return view('animal_entries.create', compact('animals'));
    }

    // Simpan data
    public function store(AnimalEntryRequest $request)
{
    $data = $request->only(['animal_id', 'entry_date', 'origin', 'keterangan', 'jumlah']);

    // Upload foto jika ada
    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('animal_photos', 'public');
    }

    AnimalEntry::create($data);

    return redirect()->route('animal_entries.index')->with('success', 'Data berhasil ditambahkan');
}


    // Hapus data
    public function destroy(AnimalEntry $animalEntry)
    {
        // Hapus foto jika ada
        if ($animalEntry->photo && Storage::disk('public')->exists($animalEntry->photo)) {
            Storage::disk('public')->delete($animalEntry->photo);
        }

        $animalEntry->delete();
        return redirect()->route('animal_entries.index')->with('success', 'Data masuk dihapus.');
    }

    // Detail data
    public function show($id)
    {
        $entry = AnimalEntry::with('animal')->findOrFail($id);
        return view('animal_entries.show', compact('entry'));
    }

    // Form edit
    public function edit($id)
    {
        $entry = AnimalEntry::findOrFail($id);
        $animals = Animal::all();
        return view('animal_entries.edit', compact('entry', 'animals'));
    }

    // Daftar data masuk
    public function index(Request $request)
{
    $search = $request->input('search');

    $entries = AnimalEntry::with('animal')
        ->when($search, function ($query, $search) {
            $query->whereHas('animal', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->orWhere('origin', 'like', "%{$search}%")   // <<=== tambahan untuk cari asal
            ->orWhere('description', 'like', "%{$search}%"); // bisa sekalian cari keterangan
        })
        ->paginate(10);

    return view('animal_entries.index', compact('entries'));
}



    // Update data
public function update(Request $request, AnimalEntry $animalEntry)
{
    $request->validate([
        'animal_id' => 'required|exists:animals,id',
        'entry_date' => 'required|date',
        'origin' => 'required|string',
        'keterangan' => 'nullable|string',
        'jumlah' => 'required|integer|min:1',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $data = $request->only(['animal_id', 'entry_date', 'origin', 'keterangan', 'jumlah']);

    // Upload foto baru jika ada
    if ($request->hasFile('photo')) {
        if ($animalEntry->photo && Storage::disk('public')->exists($animalEntry->photo)) {
            Storage::disk('public')->delete($animalEntry->photo);
        }
        $data['photo'] = $request->file('photo')->store('animal_photos', 'public');
    } else {
        $data['photo'] = $animalEntry->photo;
    }

    $animalEntry->update($data);

    return redirect()->route('animal_entries.index')->with('success', 'Data berhasil diperbarui.');
}

   // Export data hewan masuk ke PDF
public function exportPdf()
{
    $entries = AnimalEntry::with('animal')->get();

    // Konversi foto jadi Base64
    foreach ($entries as $entry) {
        if ($entry->photo && Storage::disk('public')->exists($entry->photo)) {
            $filePath = storage_path('app/public/' . $entry->photo);
            $type = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $data = file_get_contents($filePath);
            $entry->photo_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        } else {
            $entry->photo_base64 = null;
        }
    }

    // Aktifkan opsi agar DomPDF bisa render base64 image
    PDF::setOptions([
        'isRemoteEnabled' => true,
        'isHtml5ParserEnabled' => true
    ]);

    $pdf = PDF::loadView('animal_entries.pdf', compact('entries'))
        ->setPaper('A4', 'landscape');

    return $pdf->download('data-hewan-masuk.pdf');
}



}

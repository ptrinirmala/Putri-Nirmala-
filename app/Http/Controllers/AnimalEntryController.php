<?php

namespace App\Http\Controllers;

use App\Models\AnimalEntry;
use App\Models\Animal;
use App\Http\Requests\AnimalEntryRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use App\Models\ActivityLog;


class AnimalEntryController extends Controller
{
    // Menampilkan form input data hewan masuk
    public function create()
    {
        $animals = Animal::all(); // Ambil semua hewan untuk dropdown
        return view('animal_entries.create', compact('animals'));
    }

    // Menyimpan data ke database
    public function store(AnimalEntryRequest $request)
{
    $entry = AnimalEntry::create($request->validated());

    // Tambahkan log riwayat
    ActivityLog::create([
        'loggable_type' => AnimalEntry::class,
        'loggable_id' => $entry->id,
        'activity' => 'Hewan Masuk Dicatat',
        'notes' => 'Asal: ' . $entry->origin,
    ]);

    return redirect()->route('animal_entries.index')->with('success', 'Data masuk berhasil disimpan.');
}


    // Menghapus data tertentu
    public function destroy(AnimalEntry $animalEntry)
    {
        $animalEntry->delete();
        return redirect()->route('animal_entries.index')->with('success', 'Data masuk dihapus.');
    }

    // Menampilkan detail satu data
    public function show($id)
{
    $entry = AnimalEntry::with(['animal', 'activityLogs'])->findOrFail($id);
    return view('animal_entries.show', compact('entry'));
}

    // Menampilkan form edit
    public function edit($id)
    {
        $entry = AnimalEntry::findOrFail($id);
        $animals = Animal::all(); // Untuk dropdown pilihan hewan
        return view('animal_entries.edit', compact('entry', 'animals'));
    }

    // Menampilkan daftar data masuk
    public function index()
    {
        $entries = AnimalEntry::with('animal')->get(); // Ambil data + relasi hewan
        return view('animal_entries.index', compact('entries'));
    }

    public function update(AnimalEntryRequest $request, $id)
{
    $entry = AnimalEntry::findOrFail($id);
    $entry->update($request->validated());

    // Tambahkan log riwayat
    ActivityLog::create([
        'loggable_type' => AnimalEntry::class,
        'loggable_id' => $entry->id,
        'activity' => 'Data Hewan Masuk Diperbarui',
        'notes' => 'Update oleh admin.',
    ]);

    return redirect()->route('animal_entries.index')->with('success', 'Data berhasil diperbarui.');
}


public function exportPdf()
{
    $entries = AnimalEntry::with('animal')->get();
    $pdf = PDF::loadView('animal_entries.pdf', compact('entries'));
    return $pdf->download('data-hewan-masuk.pdf');
}

}

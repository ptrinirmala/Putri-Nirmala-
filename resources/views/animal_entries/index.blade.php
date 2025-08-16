@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Data Hewan Masuk</h1>

    <a href="{{ route('animal_entries.create') }}" class="btn btn-success mb-3">Tambah Masuk</a>
    <a href="{{ route('animal_entries.export.pdf') }}" class="btn btn-danger mb-3">Export PDF</a>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Hewan</th>
                        <th>Tanggal Masuk</th>
                        <th>Asal</th>
                        <th>Kondisi</th>
                        <th>Jumlah</th>
                        <th>Dokumentasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                        <tr>
                            <td>{{ $entry->animal->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($entry->entry_date)->format('d M Y') }}</td>
                            <td>{{ $entry->origin }}</td>
                            <td>{{ $entry->condition }}</td>
                            <td>{{ $entry->jumlah }}</td>
{{-- Kolom Catatan & Foto --}}
<td>
    @if($entry->photo)
        <img src="{{ asset('storage/' . $entry->photo) }}" alt="Foto Hewan" width="100" class="mb-2 d-block">
    @endif
</td>
                            <td>
                                <a href="{{ route('animal_entries.show', $entry->id) }}" class="btn btn-info btn-sm">Lihat</a>
                                <a href="{{ route('animal_entries.edit', $entry->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('animal_entries.destroy', $entry->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

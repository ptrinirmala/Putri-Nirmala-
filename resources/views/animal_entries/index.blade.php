@extends('layouts.app')

@section('content')
    <h1>Data Hewan Masuk</h1>
    <a href="{{ route('animal_entries.create') }}" class="btn btn-success">Tambah Masuk</a>
    <a href="{{ route('animal_entries.export.pdf') }}" class="btn btn-danger">Export PDF</a>

    <table class="table">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Masuk</th>
                <th>Asal</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry->animal->name }}</td>
                    <td>{{ $entry->entry_date }}</td>
                    <td>{{ $entry->origin }}</td>
                    <td>{{ $entry->condition }}</td>
                    <td>{{ $entry->jumlah }}</td>
                    <td>{{ $entry->notes }}</td>
                    <td>
                        <a href="{{ route('animal_entries.show', $entry->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        <a href="{{ route('animal_entries.edit', $entry->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        
                        <form action="{{ route('animal_entries.destroy', $entry->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

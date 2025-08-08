@extends('layouts.app')

@section('content')
    <h1>Data Hewan Keluar</h1>
    <a href="{{ route('animal_exits.create') }}" class="btn btn-success mb-3">Tambah Keluar</a>
    <a href="{{ route('animal_exits.export.pdf') }}" class="btn btn-danger mb-3">Export PDF</a>

    <table class="table">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Keluar</th>
                <th>Tujuan</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exits as $exit)
                <tr>
                    <td>{{ $exit->animal->name }}</td>
                    <td>{{ $exit->exit_date }}</td>
                    <td>{{ $exit->destination }}</td>
                    <td>{{ $exit->condition }}</td>
                    <td>{{ $exit->jumlah }}</td>
                    <td>{{ $exit->notes ?? '-' }}</td>
                    <td>
                        <a href="{{ route('animal_exits.show', $exit->id) }}" class="btn btn-info btn-sm">Lihat</a>
                        <a href="{{ route('animal_exits.edit', $exit->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('animal_exits.destroy', $exit->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

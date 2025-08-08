@extends('layouts.app')

@section('content')
<a href="{{ route('animals.exportPdf') }}" class="btn btn-outline-dark mb-3">
    <i class="bi bi-file-earmark-pdf"></i> Export Hewan (PDF)
</a>

<h2>Data Hewan</h2>
<a href="{{ route('animals.create') }}">+ Tambah Hewan</a>

@if(session('success'))
    <div>{{ session('success') }}</div>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Spesies</th>
        <th>Jenis Kelamin</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>
    @foreach($animals as $animal)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $animal->name }}</td>
        <td>{{ $animal->species }}</td>
        <td>{{ $animal->gender }}</td>
        <td>
            @if($animal->photo)
                <img src="{{ asset('storage/' . $animal->photo) }}" width="80">
            @else
                -
            @endif
        </td>
        <td>
            <a href="{{ route('animals.edit', $animal) }}">Edit</a>
            <form action="{{ route('animals.destroy', $animal) }}" method="POST" style="display:inline-block;">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $animals->links() }}
@endsection

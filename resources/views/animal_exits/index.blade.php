@extends('layouts.app')

@section('content')
    <h1>Data Hewan Keluar</h1>
    <a href="{{ route('animal_exits.create') }}" class="btn btn-success mb-3">Tambah Keluar</a>
    <a href="{{ route('animal_exits.export.pdf') }}" class="btn btn-danger mb-3">Export PDF</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Keluar</th>
                <th>Tujuan</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Dokumentasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exits as $exit)
                <tr>
                    <td>{{ $exit->animal->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($exit->exit_date)->format('d M Y') }}</td>
                    <td>{{ $exit->destination }}</td>
                    <td>{{ $exit->condition ?? '-' }}</td>
                    <td>{{ $exit->jumlah }}</td>
                    <td>
                        @if($exit->documentation)
                            @php
                                $ext = strtolower(pathinfo($exit->documentation, PATHINFO_EXTENSION));
                            @endphp

                            @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                <img src="{{ asset('storage/' . $exit->documentation) }}" alt="Dokumentasi" width="80">
                            @elseif($ext === 'pdf')
                                <a href="{{ asset('storage/documentations/' . $exit->documentation) }}" target="_blank">Lihat PDF</a>
                            @else
                                <a href="{{ asset('storage/documentations/' . $exit->documentation) }}" target="_blank">Lihat File</a>
                            @endif
                        @else
                            -
                        @endif
                    </td>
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

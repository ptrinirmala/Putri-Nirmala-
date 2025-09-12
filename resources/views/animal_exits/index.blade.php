@extends('layouts.app')

@section('content')
    <h1>Data Hewan Keluar</h1>

    <div class="d-flex justify-content-between mb-3">
        <div>
            <a href="{{ route('animal_exits.create') }}" class="btn btn-success">Tambah Keluar</a>
            <a href="{{ route('animal_exits.export.pdf') }}" class="btn btn-danger">Export PDF</a>
        </div>

    
        <!-- Form Pencarian Otomatis -->
<form action="{{ route('animal_exits.index') }}" method="GET" id="searchForm" class="mb-3">
    <input type="text" name="search" value="{{ request('search') }}" 
           class="form-control" placeholder="Cari hewan / tujuan..."
           onkeyup="document.getElementById('searchForm').submit();">
</form>

    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Keluar</th>
                <th>Tujuan</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
                <th>Dokumentasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($exits as $exit)
                <tr>
                    <td>{{ $exit->animal->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($exit->exit_date)->format('d M Y') }}</td>
                    <td>{{ $exit->destination }}</td>
                    <td>{{ $exit->keterangan ?? '-' }}</td>
                    <td>{{ $exit->jumlah }}</td>
                    <td>
                        @if($exit->documentation)
                            @php
                                $ext = strtolower(pathinfo($exit->documentation, PATHINFO_EXTENSION));
                            @endphp

                            @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                                <img src="{{ asset('storage/' . $exit->documentation) }}" alt="Dokumentasi" width="100">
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
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

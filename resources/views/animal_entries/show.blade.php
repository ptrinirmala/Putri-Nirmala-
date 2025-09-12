@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Data Hewan Masuk</h1>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Hewan</th>
                    <td>{{ $entry->animal->name }}</td>
                </tr>
                <tr>
                    <th>Tanggal Masuk</th>
                    <td>{{ \Carbon\Carbon::parse($entry->entry_date)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <th>Asal</th>
                    <td>{{ $entry->origin }}</td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td>{{ $entry->keterangan}}</td>
                </tr>
                <tr>
                    <th>Jumlah</th>
                    <td>{{ $entry->jumlah }}</td>
                </tr>
                <tr>
                    <th>Dokumentasi</th>
                    <td class="text-center">
                        @if($entry->photo)
                            <img src="{{ asset('storage/' . $entry->photo) }}" 
                                 alt="Foto Hewan" 
                                 class="img-fluid rounded"
                                 style="max-height: 200px;">
                        @else
                            <em>Tidak ada foto</em>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <a href="{{ route('animal_entries.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection

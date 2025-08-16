@extends('layouts.app')

@section('content')
    <h1>Detail Hewan Keluar</h1>

    {{-- Tabel Detail Hewan Keluar --}}
    <table class="table table-bordered">
        <tr>
            <th>Hewan</th>
            <td>{{ $exit->animal->name }}</td>
        </tr>
        <tr>
            <th>Tanggal Keluar</th>
            <td>{{ \Carbon\Carbon::parse($exit->exit_date)->format('d M Y') }}</td>
        </tr>
        <tr>
            <th>Tujuan</th>
            <td>{{ $exit->destination }}</td>
        </tr>
        <tr>
            <th>Kondisi</th>
            <td>{{ $exit->condition ?? '-' }}</td>
        </tr>
        <tr>
            <th>Alasan</th>
            <td>{{ $exit->reason }}</td>
        </tr>
        <tr>
            <th>Jumlah Ekor</th>
            <td>{{ $exit->jumlah }}</td>
        </tr>
        <tr>
            <th>Dokumentasi</th>
            <td>
                @if($exit->documentation)
                    @php
                        $ext = strtolower(pathinfo($exit->documentation, PATHINFO_EXTENSION));
                    @endphp

                    @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif']))
                        <img src="{{ asset('storage/' . $exit->documentation) }}" alt="Dokumentasi" width="150" style="object-fit: cover;">
                    @elseif($ext === 'pdf')
                        <a href="{{ asset('storage/' . $exit->documentation) }}" target="_blank">Lihat PDF</a>
                    @else
                        <a href="{{ asset('storage/' . $exit->documentation) }}" target="_blank">Unduh File</a>
                    @endif
                @else
                    -
                @endif
            </td>
        </tr>
    </table>


    <a href="{{ route('animal_exits.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection

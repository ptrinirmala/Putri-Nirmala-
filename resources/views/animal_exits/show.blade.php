@extends('layouts.app')

@section('content')
    <h1>Detail Hewan Keluar</h1>

    <table class="table">
        <tr>
            <th>Hewan</th><td>{{ $exit->animal->name }}</td>
        </tr>
        <tr>
            <th>Tanggal Keluar</th><td>{{ $exit->exit_date }}</td>
        </tr>
        <tr>
            <th>Tujuan</th><td>{{ $exit->destination }}</td>
        </tr>
        <tr>
            <th>Alasan</th><td>{{ $exit->reason }}</td>
        </tr>
        <tr>
            <th>Jumlah</th><td>{{ $exit->jumlah }}</td>
        </tr>
        <tr>
            <th>Catatan</th><td>{{ $exit->notes }}</td>
        </tr>
    </table>

    <a href="{{ route('animal_exits.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

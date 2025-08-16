@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Riwayat Data Hewan Masuk & Keluar</h1>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Jenis Hewan</th>
                <th>Tanggal Masuk</th>
                <th>Tanggal Keluar</th>
                <th>Asal</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Dokumentasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayat as $item)
            <tr>
                <td>{{ $item['hewan'] }}</td>
                <td>{{ date('d M Y', strtotime($item['tanggal_masuk'])) }}</td>
                <td>{{ date('d M Y', strtotime($item['tanggal_keluar'])) }}</td>
                <td>{{ $item['asal'] }}</td>
                <td>{{ $item['kondisi'] }}</td>
                <td>{{ $item['jumlah'] }}</td>
                <td><img src="{{ asset('storage/' . $item['dokumentasi']) }}" alt="Foto" width="80"></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

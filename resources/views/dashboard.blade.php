@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Dashboard</h1>

    {{-- Statistik --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Total Hewan</h5>
                    <h2>{{ $totalHewan }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Total Masuk</h5>
                    <h2>{{ $totalMasuk }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow">
                <div class="card-body">
                    <h5>Total Keluar</h5>
                    <h2>{{ $totalKeluar }}</h2>
                </div>
            </div>
        </div>
    </div>




    {{-- Ringkasan Bulan Ini --}}
    <div class="alert alert-info">
        Bulan ini: <strong>{{ $thisMonthEntries }}</strong> hewan masuk dan <strong>{{ $thisMonthExits }}</strong> hewan keluar.
    </div>
</div>
@endsection

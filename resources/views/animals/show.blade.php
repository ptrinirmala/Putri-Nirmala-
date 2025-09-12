@extends('layouts.app')

@section('content')
    <h1>Detail Hewan</h1>
    <p><strong>Nama:</strong> {{ $animal->name }}</p>
    <p><strong>Spesies:</strong> {{ $animal->species }}</p>
    <p><strong>Jenis:</strong> {{ $animal->jenis }}</p>

    @if($animal->photo)
        <img src="{{ asset('storage/' . $animal->photo) }}" width="200">
    @endif
    <br><br>
    <a href="{{ route('animals.index') }}" class="btn btn-secondary">Kembali</a>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Riwayat Pergerakan: {{ $animal->name }}</h2>
    <hr>

    @if($history->isEmpty())
        <p>Tidak ada riwayat tersedia.</p>
    @else
        <ul class="list-group">
            @foreach($history as $record)
                <li class="list-group-item">
                    <strong>{{ $record->type }}:</strong> {{ $record->date }} <br>
                    <strong>Lokasi:</strong> {{ $record->location }} <br>
                    <strong>Kondisi:</strong> {{ $record->condition }} <br>
                    @if($record->notes)
                        <strong>Catatan:</strong> {{ $record->notes }}
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('animals.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection

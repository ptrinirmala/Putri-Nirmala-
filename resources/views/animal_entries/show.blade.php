@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Data Hewan Masuk</h1>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama Hewan:</strong> {{ $entry->animal->name }}</p>
            <p><strong>Tanggal Masuk:</strong> {{ $entry->entry_date }}</p>
            <p><strong>Asal:</strong> {{ $entry->origin }}</p>
            <p><strong>Kondisi:</strong> {{ $entry->condition }}</p>
            <p><strong>Jumlah:</strong> {{ $entry->jumlah }}</p>
            <p><strong>Catatan:</strong> {{ $entry->notes }}</p>
            
        </div>
    </div>

    <a href="{{ route('animal_entries.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
<h4>Riwayat Aktivitas</h4>
<ul>
@forelse($entry->activityLogs as $log)
    <li>
        <strong>{{ $log->created_at->format('d M Y H:i') }}</strong> – 
        {{ $log->activity }}<br>
        @if($log->notes)
            <em>{{ $log->notes }}</em>
        @endif
    </li>
@empty
    <li>Tidak ada riwayat aktivitas.</li>
@endforelse
</ul>

@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data Hewan Masuk</h1>

    <form action="{{ route('animal_entries.update', $entry->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama Hewan --}}
        <div class="mb-3">
            <label for="animal_id" class="form-label">Nama Hewan</label>
            <select name="animal_id" id="animal_id" class="form-control @error('animal_id') is-invalid @enderror">
                @foreach($animals as $animal)
                    <option value="{{ $animal->id }}" {{ $entry->animal_id == $animal->id ? 'selected' : '' }}>
                        {{ $animal->name }}
                    </option>
                @endforeach
            </select>
            @error('animal_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tanggal Masuk --}}
        <div class="mb-3">
            <label for="entry_date" class="form-label">Tanggal Masuk</label>
            <input type="date" name="entry_date" id="entry_date"
                   class="form-control @error('entry_date') is-invalid @enderror"
                   value="{{ old('entry_date', $entry->entry_date) }}">
            @error('entry_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Asal --}}
        <div class="mb-3">
            <label for="origin" class="form-label">Asal</label>
            <input type="text" name="origin" id="origin"
                   class="form-control @error('origin') is-invalid @enderror"
                   value="{{ old('origin', $entry->origin) }}">
            @error('origin')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Kondisi --}}
        <div class="mb-3">
            <label for="condition" class="form-label">Kondisi</label>
            <input type="text" name="condition" id="condition"
                   class="form-control @error('condition') is-invalid @enderror"
                   value="{{ old('condition', $entry->condition) }}">
            @error('condition')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Jumlah Ekor --}}
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Ekor</label>
            <input type="number" name="jumlah" id="jumlah"
                class="form-control @error('jumlah') is-invalid @enderror"
                value="{{ old('jumlah', $entry->jumlah) }}" min="1" required>
            @error('jumlah')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Foto Hewan --}}
        <div class="mb-3">
            <label for="photo" class="form-label">Dokumentasi</label>
            <input type="file" name="photo" class="form-control">
            @if($entry->photo)
                <img src="{{ asset('storage/' . $entry->photo) }}" alt="Foto Hewan" width="120" class="mt-2">
            @endif
        </div>

        {{-- Tombol Submit --}}
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection

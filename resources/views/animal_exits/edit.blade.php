@extends('layouts.app')

@section('content')
    <h1>Edit Data Hewan Keluar</h1>

    <form action="{{ route('animal_exits.update', $exit->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="animal_id" class="form-label">Hewan</label>
            <select name="animal_id" id="animal_id" class="form-control" required>
                <option value="">-- Pilih Hewan --</option>
                @foreach($animals as $animal)
                    <option value="{{ $animal->id }}" {{ old('animal_id', $exit->animal_id) == $animal->id ? 'selected' : '' }}>
                        {{ $animal->name }}
                    </option>
                @endforeach
            </select>
            @error('animal_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="exit_date" class="form-label">Tanggal Keluar</label>
            <input type="date" name="exit_date" id="exit_date" class="form-control" value="{{ old('exit_date', $exit->exit_date) }}" required>
            @error('exit_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="destination" class="form-label">Tujuan</label>
            <input type="text" name="destination" id="destination" class="form-control" value="{{ old('destination', $exit->destination) }}" required>
            @error('destination')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="condition" class="form-label">Kondisi (Opsional)</label>
            <input type="text" name="condition" id="condition" class="form-control" value="{{ old('condition', $exit->condition) }}">
            @error('condition')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="reason" class="form-label">Alasan</label>
            <input type="text" name="reason" id="reason" class="form-control" value="{{ old('reason', $exit->reason) }}" required>
            @error('reason')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Ekor</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" value="{{ old('jumlah', $exit->jumlah) }}" min="1" required>
            @error('jumlah')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="documentation" class="form-label">Dokumentasi (Opsional)</label>
            <input type="file" name="documentation" id="documentation" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
@if($exit->documentation)
    <a href="{{ asset('storage/' . $exit->documentation) }}" target="_blank">
        <img src="{{ asset('storage/' . $exit->documentation) }}" 
             alt="Dokumentasi" 
             style="max-width: 200px; height: auto;">
    </a>
@endif


            @error('documentation')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection

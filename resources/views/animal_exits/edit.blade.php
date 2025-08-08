@extends('layouts.app')

@section('content')
    <h1>Edit Data Hewan Keluar</h1>

    <form action="{{ route('animal_exits.update', $exit->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="animal_id">Hewan</label>
            <select name="animal_id" class="form-control">
                @foreach($animals as $animal)
                    <option value="{{ $animal->id }}" {{ $exit->animal_id == $animal->id ? 'selected' : '' }}>
                        {{ $animal->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="exit_date">Tanggal Keluar</label>
            <input type="date" name="exit_date" class="form-control" value="{{ $exit->exit_date }}">
        </div>

        <div class="mb-3">
            <label for="destination">Tujuan</label>
            <input type="text" name="destination" class="form-control" value="{{ $exit->destination }}">
        </div>

        <div class="form-group">
    <label for="condition">Kondisi</label>
    <input type="text" name="condition" id="condition" class="form-control" value="{{ old('condition', $exit->condition ?? '') }}">
</div>


        <div class="mb-3">
            <label for="reason">Alasan</label>
            <input type="text" name="reason" class="form-control" value="{{ $exit->reason }}">
        </div>
        {{-- Jumlah Ekor --}}
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Ekor</label>
            <input type="number" name="jumlah" id="jumlah"
        class="form-control @error('jumlah') is-invalid @enderror"
    value="{{ old('jumlah', $exit->jumlah) }}"min="1" required>
    @error('jumlah')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
        <div class="mb-3">
            <label for="notes">Catatan</label>
            <textarea name="notes" class="form-control">{{ $exit->notes }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Data Hewan Keluar</h1>

    {{-- Tampilkan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('animal_exits.store') }}" method="POST">
        @csrf

        {{-- Hewan --}}
        <div class="mb-3">
            <label for="animal_id">Hewan</label>
            <select name="animal_id" class="form-control" required>
                <option value="">-- Pilih Hewan --</option>
                @foreach($animals as $animal)
                    <option value="{{ $animal->id }}" {{ old('animal_id') == $animal->id ? 'selected' : '' }}>
                        {{ $animal->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal Keluar --}}
        <div class="mb-3">
            <label for="exit_date">Tanggal Keluar</label>
            <input type="date" name="exit_date" class="form-control" value="{{ old('exit_date') }}" required>
        </div>

        {{-- Tujuan --}}
        <div class="mb-3">
            <label for="destination">Tujuan</label>
            <input type="text" name="destination" class="form-control" value="{{ old('destination') }}" required>
        </div>

        {{-- Kondisi --}}
        <div class="mb-3">
            <label for="condition">Kondisi</label>
            <input type="text" name="condition" id="condition" class="form-control" value="{{ old('condition') }}">
        </div>

        {{-- Alasan --}}
        <div class="mb-3">
            <label for="reason">Alasan</label>
            <input type="text" name="reason" class="form-control" value="{{ old('reason') }}" required>
        </div>

        {{-- Jumlah Ekor --}}
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Ekor</label>
            <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
        </div>

        {{-- Catatan --}}
        <div class="mb-3">
            <label for="notes">Catatan</label>
            <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
@endsection

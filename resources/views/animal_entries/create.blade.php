@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Data Hewan Masuk</h1>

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

    {{-- Form utama --}}
    <form action="{{ route('animal_entries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nama Hewan --}}
        <div class="mb-3">
            <label for="animal_id">Nama Hewan</label>
            <select name="animal_id" class="form-control" required>
                <option value="">-- Pilih Hewan --</option>
                @foreach ($animals as $animal)
                    <option value="{{ $animal->id }}" {{ old('animal_id') == $animal->id ? 'selected' : '' }}>
                        {{ $animal->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tanggal Masuk --}}
        <div class="mb-3">
            <label for="entry_date">Tanggal Masuk</label>
            <input type="date" name="entry_date" class="form-control" value="{{ old('entry_date') }}" required>
        </div>

        {{-- Asal --}}
        <div class="mb-3">
            <label for="origin">Asal</label>
            <input type="text" name="origin" class="form-control" value="{{ old('origin') }}" required>
        </div>

        {{-- Kondisi --}}
        <div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <input type="text" name="keterangan" id="keterangan"
           class="form-control"
           value="{{ old('keterangan', $entry->keterangan ?? '') }}">
</div>


        {{-- Jumlah Ekor --}}
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Ekor</label>
            <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
        </div>


        {{-- Foto Hewan --}}
        <div class="mb-3">
            <label for="photo" class="form-label">Dokumentasi</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection

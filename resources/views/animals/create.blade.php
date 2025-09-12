@extends('layouts.app')

@section('content')
<h2>Tambah Data Hewan</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('animals.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="name">Nama Hewan:</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label for="species">Spesies:</label>
        <input type="text" name="species" class="form-control">
    </div>

    <div class="form-group">
    <label for="jenis">Jenis Hewan:</label>
    <select name="jenis" id="jenis" class="form-control" required>
        <option value="Burung">Burung</option>
        <option value="Reptil">Reptil</option>
        <option value="Mamalia">Mamalia</option>
    </select>
</div>


    <div class="mb-3">
        <label for="photo">Foto:</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection

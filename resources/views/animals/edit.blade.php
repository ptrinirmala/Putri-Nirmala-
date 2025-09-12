@extends('layouts.app')

@section('content')
<h2>Edit Data Hewan</h2>
<form action="{{ route('animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <label>Nama Hewan:</label><br>
    <input type="text" name="name" value="{{ $animal->name }}"><br>

    <label>Spesies:</label><br>
    <input type="text" name="species" value="{{ $animal->species }}"><br>

<label>Jenis Hewan:</label><br>
<select name="jenis">
    <option value="Burung" @if(isset($animal) && $animal->jenis == 'Burung') selected @endif>Burung</option>
    <option value="Reptil" @if(isset($animal) && $animal->jenis == 'Reptil') selected @endif>Reptil</option>
    <option value="Mamalia" @if(isset($animal) && $animal->jenis == 'Mamalia') selected @endif>Mamalia</option>
</select><br>


    <label>Foto:</label><br>
    <input type="file" name="photo"><br>
    @if($animal->photo)
        <img src="{{ asset('storage/' . $animal->photo) }}" width="100">
    @endif<br><br>

    <button type="submit">Update</button>
</form>
@endsection

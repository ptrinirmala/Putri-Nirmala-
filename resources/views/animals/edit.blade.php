@extends('layouts.app')

@section('content')
<h2>Edit Data Hewan</h2>
<form action="{{ route('animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <label>Nama Hewan:</label><br>
    <input type="text" name="name" value="{{ $animal->name }}"><br>

    <label>Spesies:</label><br>
    <input type="text" name="species" value="{{ $animal->species }}"><br>

    <label>Jenis Kelamin:</label><br>
    <select name="gender">
        <option value="Jantan" @if($animal->gender == 'Jantan') selected @endif>Jantan</option>
        <option value="Betina" @if($animal->gender == 'Betina') selected @endif>Betina</option>
    </select><br>

    <label>Foto:</label><br>
    <input type="file" name="photo"><br>
    @if($animal->photo)
        <img src="{{ asset('storage/' . $animal->photo) }}" width="100">
    @endif<br><br>

    <button type="submit">Update</button>
</form>
@endsection

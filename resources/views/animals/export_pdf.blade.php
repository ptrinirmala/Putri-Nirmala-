<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Export Data Hewan</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
        img {
            width: 80px;
            height: auto;
        }
    </style>
</head>
<body>
    <h3>Daftar Hewan</h3>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Spesies</th>
                <th>Jenis Kelamin</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($animals as $animal)
            <tr>
                <td>{{ $animal->name }}</td>
                <td>{{ $animal->species }}</td>
                <td>{{ $animal->gender }}</td>
                <td>
                    @if ($animal->photo && file_exists(public_path('storage/' . $animal->photo)))
                        <img src="{{ public_path('storage/' . $animal->photo) }}" alt="Foto Hewan">
                        <img src="{{ public_path('storage/' . $animal->photo) }}" width="100">

                    @else
                        Tidak Ada Gambar
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

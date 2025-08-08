<!DOCTYPE html>
<html>
<head>
    <title>Data Hewan</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h2>Data Hewan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Hewan</th>
                <th>Jenis</th>
                <th>Asal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($animals as $index => $animal)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $animal->name }}</td>
                <td>{{ $animal->species }}</td>
                <td>{{ $animal->origin }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

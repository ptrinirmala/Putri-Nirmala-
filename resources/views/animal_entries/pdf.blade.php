<!DOCTYPE html>
<html>
<head>
    <title>Data Hewan Masuk</title>
    <style>
        body { font-family: sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 6px;
            font-size: 12px;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h2 align="center">Laporan Data Hewan Masuk</h2>
    <table>
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Masuk</th>
                <th>Asal</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
            <tr>
                <td>{{ $entry->animal->name }}</td>
                <td>{{ $entry->entry_date }}</td>
                <td>{{ $entry->origin }}</td>
                <td>{{ $entry->condition ?? '-' }}</td>
                <td>{{ $entry->jumlah }}</td>
                <td>{{ $entry->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

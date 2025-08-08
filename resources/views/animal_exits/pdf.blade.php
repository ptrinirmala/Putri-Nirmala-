<!DOCTYPE html>
<html>
<head>
    <title>Data Hewan Keluar</title>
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
    <h2 align="center">Laporan Data Hewan Keluar</h2>
    <table>
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Keluar</th>
                <th>Tujuan</th>
                <th>Alasan</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($exits as $exit)
            <tr>
                <td>{{ $exit->animal->name }}</td>
                <td>{{ $exit->exit_date }}</td>
                <td>{{ $exit->destination }}</td>
                <td>{{ $exit->reason }}</td>
                <td>{{ $exit->condition ?? '-' }}</td>
                <td>{{ $exit->quantity }}</td>
                <td>{{ $exit->notes ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Hewan Keluar</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        th { background-color: #eee; }
        img {
            max-height: 80px;
            max-width: 80px;
            object-fit: cover;
            display: block;
            margin: auto;
        }
    </style>
</head>
<body>
    <h2>Laporan Data Hewan Keluar</h2>
    <table>
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Keluar</th>
                <th>Tujuan</th>
                <th>Keterangan</th>
                <th>Jumlah</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
    <tr>
            <td>{{ $entry->animal->name }}</td>
            <td>{{ \Carbon\Carbon::parse($entry->exit_date)->format('d-m-Y') }}</td>
            <td>{{ $entry->destination ?? '-' }}</td>
            <td>{{ $entry->keterangan ?? '-' }}</td>
            <td>{{ $entry->jumlah ?? '-' }}</td>
            <td>
            @if($entry->documentation_base64)
                <img src="{{ $entry->documentation_base64 }}" alt="Foto Hewan">
            @else
                -
            @endif
        </td>
    </tr>
@endforeach

        </tbody>
    </table>
</body>
</html>

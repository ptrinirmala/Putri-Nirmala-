<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Hewan Masuk</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }
        img {
            max-height: 80px;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Data Hewan Masuk</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Hewan</th>
                <th>Tanggal Masuk</th>
                <th>Asal</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Dokumentasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry->animal->name }}</td>
                    <td>{{ $entry->entry_date }}</td>
                    <td>{{ $entry->origin }}</td>
                    <td>{{ $entry->condition }}</td>
                    <td>{{ $entry->jumlah }}</td>
                    <td>
                        @if($entries && count($entries) > 0)
    @foreach($entries as $entry)
        <p>{{ $entry->animal->name }}</p>
    @endforeach
@else
    <p>Tidak ada data</p>
@endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

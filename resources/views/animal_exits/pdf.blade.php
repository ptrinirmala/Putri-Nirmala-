<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Hewan Masuk</title>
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
    <h2>Laporan Data Hewan Masuk</h2>
    <table>
        <thead>
            <tr>
                <th>Hewan</th>
                <th>Tanggal Masuk</th>
                <th>Foto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry->animal->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($entry->entry_date)->format('d-m-Y') }}</td>
                    <td>
                        @php
                            $fullPath = storage_path('app/public/' . $entry->photo);
                        @endphp
                        @if($entry->photo && file_exists($fullPath))
                            @php
                                $type = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                                if (in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
                                    $data = file_get_contents($fullPath);
                                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                } else {
                                    $base64 = null;
                                }
                            @endphp
                            @if($base64)
                                <img src="{{ $base64 }}">
                            @else
                                (Format tidak didukung)
                            @endif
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

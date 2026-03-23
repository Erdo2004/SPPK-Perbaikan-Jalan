<!DOCTYPE html>
<html>
<head>
    <title>Hasil Prioritas VIKOR</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Hasil Perhitungan VIKOR</h2>
    <table>
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>Nama Jalan</th>
                <th>Nilai Q</th>
                <th>Metode</th>
                <th>Periode</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasil['ranking'] as $item)
            <tr>
                <td>{{ $item->peringkat }}</td>
                <td>{{ $item->nama_jalan }}</td>
                <td>{{ number_format($item->skor_q, 5) }}</td>
                <td>VIKOR</td>
                <td>{{ now()->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
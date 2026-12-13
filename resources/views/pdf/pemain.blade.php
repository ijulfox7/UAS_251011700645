<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Laporan Data Pemain Panjat Tebing</h2>
    <p>Dicetak: {{ now('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>
    <table>
        <tr><th>ID</th><th>Gambar</th><th>Nama Pemain</th><th>Cabang Olahraga</th><th>Klub</th><th>Usia</th></tr>
        @forelse ($pemains as $p)
            <tr>
                <td>{{ $p->id_pemain }}</td>
                <td><img src="{{ storage_path('app/public/'.$p->gambar) }}" width="50"></td>
                <td>{{ $p->nama_pemain }}</td>
                <td>{{ $p->cabang_olahraga }}</td>
                <td>{{ $p->klub }}</td>
                <td>{{ $p->usia }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data.</td></tr>
        @endforelse
    </table>
</body>
</html>
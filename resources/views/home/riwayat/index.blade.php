<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h1>Riwayat Transaksi</h1>
    <a href="{{ route('produk.index') }}">← Kembali ke Produk</a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $index => $trx)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $trx->nama_produk }}</td>
                    <td>{{ $trx->jumlah }}</td>
                    <td>Rp {{ number_format($trx->harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                    <td>{{ $trx->created_at->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

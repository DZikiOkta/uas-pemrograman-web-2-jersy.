<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Toko Jersey</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0f172a; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background-color: #0f172a; color: #ffffff; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #f1f5f9; }
    </style>
</head>
<body>

    <div class="header">
        <h2>TOKO JERSEY</h2>
        <p>Laporan Rekap Transaksi Penjualan</p>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="20%">Waktu Transaksi</th>
                <th width="35%">Nama Jersey</th>
                <th class="text-center" width="12%">Qty</th>
                <th class="text-right" width="28%">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $index => $t)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->product->nama_barang ?? '-' }}</td>
                    <td class="text-center">{{ $t->jumlah }} pcs</td>
                    <td class="text-right">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-center">{{ $transactions->sum('jumlah') }} pcs</td>
                <td class="text-right">Rp {{ number_format($transactions->sum('total_harga'), 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
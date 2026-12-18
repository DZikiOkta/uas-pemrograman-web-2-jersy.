<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi #{{ $transaction->id }}</title>
    <style>
        body { font-family: monospace; font-size: 11px; color: #000; margin: 0; padding: 10px; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 0; vertical-align: top; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
    </style>
</head>
<body>

    <div class="center">
        <div class="bold" style="font-size: 14px;">TOKO JERSEY</div>
        <div>Nota Penjualan Kasir</div>
        <div>{{ $transaction->created_at->format('d/m/Y H:i') }} WIB</div>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td>No. Nota</td>
            <td class="right">#{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="right">Admin</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td colspan="2" class="bold">{{ $transaction->product->nama_barang ?? 'Produk' }}</td>
        </tr>
        <tr>
            <td>{{ $transaction->jumlah }} x Rp {{ number_format($transaction->product->harga ?? 0, 0, ',', '.') }}</td>
            <td class="right">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr class="bold" style="font-size: 12px;">
            <td>TOTAL</td>
            <td class="right">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="center" style="margin-top: 10px;">
        <div>Terima kasih sudah berbelanja!</div>
        <div>Barang yang dibeli tidak dapat ditukar</div>
    </div>

</body>
</html>
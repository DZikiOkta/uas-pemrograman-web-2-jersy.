<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Jersey</title>
    <style>
        /* Pengaturan dasar halaman PDF */
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        /* Bagian judul/kop laporan */
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0f172a; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #666; }
        /* Pengaturan tabel laporan */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background-color: #0f172a; color: #ffffff; }
        .text-center { text-align: center; }
        /* Bagian ringkasan total di bawah tabel */
        .footer { margin-top: 25px; text-align: right; font-size: 11px; color: #555; }
    </style>
</head>
<body>

    <div class="header">
        <h2>TOKO JERSEY</h2>
        <p>Laporan Katalog & Ketersediaan Stok Jersey</p>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="30%">Nama Jersey</th>
                <th width="20%">Harga</th>
                <th class="text-center" width="12%">Stok</th>
                <th width="33%">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Perulangan untuk menampilkan semua data jersey dari database -->
            @foreach ($products as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $p->nama_barang }}</td>
                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $p->stok }} pcs</td>
                    <td>{{ $p->deskripsi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Jenis Produk: <b>{{ $products->count() }} Item</b> | Total Stok: <b>{{ $products->sum('stok') }} Pcs</b></p>
    </div>

</body>
</html>
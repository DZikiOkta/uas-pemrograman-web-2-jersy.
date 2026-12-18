<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kasir — Toko Jersey</title>
    <!-- Memuat Tailwind CSS & Ikon Material -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<!-- FONT  -->
<!-- Font Pixelify Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body, button, input, select, textarea {
        font-family: 'Pixelify Sans', sans-serif !important;
    }
    
    .material-icons {
        font-family: 'Material Icons' !important;
    }
</style>
<!-- FONT  -->



<body class="bg-slate-50 text-slate-800 min-h-screen">

    <!-- ================================================================
         1. BAGIAN HEADER / NAVBAR & TOMBOL NAVIGASI
         Fungsi: Menampilkan judul Kasir, tombol Kembali ke Katalog, & Logout
         ================================================================ -->
    <header class="bg-slate-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-3">
                <div class="bg-emerald-500 p-2 rounded-lg flex items-center justify-center">
                    <span class="material-icons text-white text-2xl">point_of_sale</span>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-wide">KASIR TOKO JERSEY</h1>
                    <p class="text-xs text-slate-400">Transaksi Penjualan & Riwayat</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <!-- Tombol kembali ke halaman Katalog Produk -->
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs bg-slate-800 hover:bg-slate-700 border border-slate-700 px-3.5 py-1.5 rounded-full text-white font-medium transition">
                    <span class="material-icons text-sm">inventory_2</span>
                    Kembali ke Katalog
                </a>
                <!-- Form Logout (POST ke AuthController@logout) -->
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 text-xs bg-red-600 hover:bg-red-700 text-white px-3.5 py-1.5 rounded-full font-medium transition">
                        <span class="material-icons text-sm">logout</span>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>
    <!-- ==================== AKHIR BAGIAN HEADER ==================== -->


    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- ================================================================
             2. BAGIAN NOTIFIKASI (SUKSES & ERROR)
             Fungsi: Muncul otomatis setelah transaksi berhasil / stok kurang
             ================================================================ -->
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm font-medium">
                <span class="material-icons text-emerald-500 text-lg">check_circle</span>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm font-medium">
                <span class="material-icons text-red-500 text-lg">error</span>
                {{ session('error') }}
            </div>
        @endif
        <!-- ================== AKHIR BAGIAN NOTIFIKASI ================== -->


        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- ================================================================
                 3. BAGIAN FORM TRANSAKSI BARU (KASIR)
                 Fungsi: Memilih jersey, isi jumlah beli, & mengurangi stok otomatis
                 ================================================================ -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 h-fit">
                <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <span class="material-icons text-emerald-600">shopping_cart</span>
                    Catat Penjualan
                </h2>
                <!-- Form kirim data ke TransactionController@store -->
                <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Jersey</label>
                        <select name="product_id" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->nama_barang }} (Rp {{ number_format($p->harga, 0, ',', '.') }} | Stok: {{ $p->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah Beli (Pcs)</label>
                        <input type="number" name="jumlah" min="1" value="1" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl shadow-sm transition">
                        Proses Transaksi
                    </button>
                </form>
            </div>
            <!-- =============== AKHIR BAGIAN FORM TRANSAKSI =============== -->


            <!-- ================================================================
                 4. BAGIAN TABEL RIWAYAT, TOTAL OMZET & TOMBOL CETAK LAPORAN PDF
                 Fungsi: Menampilkan riwayat penjualan, omzet, cetak PDF, & struk
                 ================================================================ -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

                <!-- Header Tabel: Judul, Total Omzet, & Tombol Cetak Laporan PDF -->
                <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <h3 class="font-semibold text-slate-700">Riwayat Penjualan Terbaru</h3>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-emerald-600">
                            Total Omzet: Rp {{ number_format($transactions->sum('total_harga'), 0, ',', '.') }}
                        </span>
                        <!-- Tombol Cetak Rekap Laporan Penjualan PDF (route transactions.pdf) -->
                        <a href="{{ route('transactions.pdf') }}" class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold px-3.5 py-2 rounded-lg shadow-sm transition">
                            <span class="material-icons text-sm">picture_as_pdf</span>
                            Cetak Laporan PDF
                        </a>
                    </div>
                </div>

                <!-- Isi Tabel Riwayat Transaksi -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                                <th class="py-3 px-6 font-semibold">Waktu</th>
                                <th class="py-3 px-6 font-semibold">Nama Jersey</th>
                                <th class="py-3 px-6 font-semibold text-center">Qty</th>
                                <th class="py-3 px-6 font-semibold text-right">Total Harga</th>
                                <th class="py-3 px-6 font-semibold text-center">Struk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 text-sm">
                            @forelse ($transactions as $t)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-3.5 px-6 text-slate-500 text-xs whitespace-nowrap">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-3.5 px-6 font-semibold text-slate-800">{{ $t->product->nama_barang ?? '-' }}</td>
                                    <td class="py-3.5 px-6 text-center">{{ $t->jumlah }} pcs</td>
                                    <td class="py-3.5 px-6 text-right font-bold text-emerald-600 whitespace-nowrap">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                    <!-- Tombol Cetak Struk Nota per Transaksi (buka PDF di tab baru) -->
                                    <td class="py-3.5 px-6 text-center whitespace-nowrap">
                                        <a href="{{ route('transactions.struk', $t->id) }}" target="_blank" class="inline-flex items-center gap-1 bg-slate-800 hover:bg-slate-900 text-white text-xs px-3 py-1.5 rounded-lg transition">
                                            <span class="material-icons text-sm">receipt_long</span>
                                            Struk
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <!-- Tampilan jika belum ada transaksi sama sekali -->
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400">Belum ada transaksi penjualan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
            <!-- =============== AKHIR BAGIAN TABEL RIWAYAT =============== -->

        </div>
    </main>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk — Toko Jersey</title>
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
         1. BAGIAN HEADER / NAVBAR, TOMBOL KASIR & LOGOUT
         ================================================================ -->
    <header class="bg-slate-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-3">
                <div class="bg-emerald-500 p-2 rounded-lg flex items-center justify-center">
                    <span class="material-icons text-white text-2xl">checkroom</span>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-wide">TOKO JERSEY</h1>
                    <p class="text-xs text-slate-400">Manajemen Stok & Katalog Jersey</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs bg-slate-800 border border-slate-700 px-3 py-1.5 rounded-full text-emerald-400 font-medium">
                    ● Admin Panel
                </span>

                <!-- Tombol menuju halaman Kasir -->
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1.5 text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 rounded-full font-medium transition">
                    <span class="material-icons text-sm">point_of_sale</span>
                    Kasir
                </a>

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
             2. BAGIAN NOTIFIKASI SUKSES
             ================================================================ -->
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-2 text-sm font-medium">
                <span class="material-icons text-emerald-500 text-lg">check_circle</span>
                {{ session('success') }}
            </div>
        @endif


        <!-- ================================================================
             3. BAGIAN JUDUL, TOMBOL CETAK PDF & TAMBAH JERSEY
             ================================================================ -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Daftar Produk Jersey</h2>
                <p class="text-sm text-slate-500 mt-1">Kelola koleksi jersey, harga, foto, dan ketersediaan stok toko Anda.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('products.pdf') }}" class="inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
                    <span class="material-icons text-lg">picture_as_pdf</span>
                    Cetak PDF
                </a>
                <button type="button" onclick="toggleModal()" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                    <span class="material-icons text-lg">add_circle</span>
                    Tambah Jersey
                </button>
            </div>
        </div>


        <!-- ================================================================
             4. BAGIAN KARTU RINGKASAN
             ================================================================ -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="bg-blue-50 text-blue-600 p-3 rounded-lg">
                    <span class="material-icons">inventory_2</span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Produk</p>
                    <p class="text-2xl font-bold text-slate-800">{{ isset($products) ? $products->count() : 0 }} <span class="text-sm font-normal text-slate-500">Item</span></p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="bg-emerald-50 text-emerald-600 p-3 rounded-lg">
                    <span class="material-icons">layers</span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Stok</p>
                    <p class="text-2xl font-bold text-slate-800">{{ isset($products) ? $products->sum('stok') : 0 }} <span class="text-sm font-normal text-slate-500">Pcs</span></p>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div class="bg-amber-50 text-amber-600 p-3 rounded-lg">
                    <span class="material-icons">storefront</span>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Status Toko</p>
                    <p class="text-lg font-bold text-emerald-600">Aktif & Siap Jual</p>
                </div>
            </div>
        </div>


        <!-- ================================================================
             5. BAGIAN TABEL KATALOG JERSEY (SUDAH ADA KOLOM FOTO)
             ================================================================ -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <h3 class="font-semibold text-slate-700">Katalog Stok Jersey</h3>
                <span class="text-xs text-slate-400">Urutan data terbaru</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                            <th class="py-3.5 px-6 font-semibold">Foto</th>
                            <th class="py-3.5 px-6 font-semibold">Nama Jersey</th>
                            <th class="py-3.5 px-6 font-semibold">Harga</th>
                            <th class="py-3.5 px-6 font-semibold text-center">Stok</th>
                            <th class="py-3.5 px-6 font-semibold">Deskripsi</th>
                            <th class="py-3.5 px-6 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-sm">
                        @forelse ($products as $p)
                            <tr class="hover:bg-slate-50 transition">
                                <!-- KOLOM BARU: Menampilkan Foto Jersey -->
                                <td class="py-3 px-6">
                                    @if ($p->foto)
                                        <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama_barang }}" class="w-12 h-12 object-cover rounded-lg border border-slate-200">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400">
                                            <span class="material-icons text-xl">image</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 font-semibold text-slate-800">{{ $p->nama_barang }}</td>
                                <td class="py-4 px-6 font-bold text-emerald-600 whitespace-nowrap">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td class="py-4 px-6 text-center">
                                    @if($p->stok > 5)
                                        <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full">{{ $p->stok }} pcs</span>
                                    @elseif($p->stok > 0)
                                        <span class="bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full">Menipis ({{ $p->stok }})</span>
                                    @else
                                        <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Habis</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-slate-500">{{ $p->deskripsi }}</td>
                                <td class="py-4 px-6 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button"
                                            data-id="{{ $p->id }}"
                                            data-nama="{{ $p->nama_barang }}"
                                            data-harga="{{ $p->harga }}"
                                            data-stok="{{ $p->stok }}"
                                            data-deskripsi="{{ $p->deskripsi }}"
                                            onclick="toggleEdit(this)"
                                            title="Edit Jersey"
                                            class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg transition">
                                            <span class="material-icons text-xl">edit</span>
                                        </button>

                                        <form id="form-delete-{{ $p->id }}" action="{{ route('products.destroy', $p->id) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button"
                                            data-id="{{ $p->id }}"
                                            onclick="confirmDelete(this)"
                                            title="Hapus Jersey"
                                            class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition">
                                            <span class="material-icons text-xl">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center text-slate-400">
                                    <span class="material-icons text-5xl mb-2 text-slate-300">checkroom</span>
                                    <p class="font-medium text-slate-600">Belum ada produk jersey</p>
                                    <p class="text-xs mt-1">Klik tombol <b>Tambah Jersey</b> untuk mulai mengisi katalog toko Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <!-- ================== AKHIR BAGIAN TABEL ================== -->

    </main>


    <!-- ================================================================
         6. MODAL TAMBAH JERSEY (SUDAH ADA UPLOAD FOTO)
         Penting: enctype="multipart/form-data" wajib untuk upload file
         ================================================================ -->
    <div id="modal-tambah-item" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex justify-between items-center">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <span class="material-icons text-emerald-400">add_circle</span>
                    Tambah Jersey Baru
                </h2>
                <button type="button" onclick="toggleModal()" class="text-slate-400 hover:text-white transition">
                    <span class="material-icons">close</span>
                </button>
            </div>
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Jersey</label>
                    <input type="text" name="nama_barang" placeholder="Contoh: Jersey Home MU 2026" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" placeholder="150000" min="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok (Pcs)</label>
                        <input type="number" name="stok" placeholder="10" min="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" placeholder="Bahan Dry-fit, Grade Ori, ukuran M/L/XL..." class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required></textarea>
                </div>
                <!-- INPUT BARU: Upload Foto Jersey -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Foto Jersey (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks 2MB)</p>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow-sm transition">Simpan Jersey</button>
                </div>
            </form>
        </div>
    </div>


    <!-- ================================================================
         7. MODAL EDIT JERSEY (SUDAH ADA GANTI FOTO)
         ================================================================ -->
    <div id="modal-edit-item" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 bg-slate-900 text-white flex justify-between items-center">
                <h2 class="text-lg font-bold flex items-center gap-2">
                    <span class="material-icons text-emerald-400">edit</span>
                    Edit Jersey
                </h2>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-white transition">
                    <span class="material-icons">close</span>
                </button>
            </div>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Jersey</label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <input type="number" id="edit_harga" name="harga" min="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Stok (Pcs)</label>
                        <input type="number" id="edit_stok" name="stok" min="0" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500" required></textarea>
                </div>
                <!-- INPUT BARU: Ganti Foto Jersey -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Foto Jersey (Opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="w-full border border-slate-300 rounded-xl px-3 py-2 text-sm">
                    <p class="text-[11px] text-slate-400 mt-1">Biarkan kosong jika tidak ingin mengganti foto</p>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow-sm transition">Update Jersey</button>
                </div>
            </form>
        </div>
    </div>


    <!-- ================================================================
         8. JAVASCRIPT MODAL & KONFIRMASI HAPUS
         ================================================================ -->
    <script>
        function toggleModal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function toggleEdit(button) {
            const modal = document.getElementById('modal-edit-item');
            document.getElementById('form-edit').action = '/products/' + button.dataset.id;
            document.getElementById('edit_nama_barang').value = button.dataset.nama;
            document.getElementById('edit_harga').value = button.dataset.harga;
            document.getElementById('edit_stok').value = button.dataset.stok;
            document.getElementById('edit_deskripsi').value = button.dataset.deskripsi;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeEditModal() {
            const modal = document.getElementById('modal-edit-item');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function confirmDelete(button) {
            if (confirm('Yakin ingin menghapus jersey ini?')) {
                document.getElementById('form-delete-' + button.dataset.id).submit();
            }
        }
    </script>

</body>
</html>
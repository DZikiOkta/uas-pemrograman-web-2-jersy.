<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use Barryvdh\DomPDF\Facade\Pdf; // Library DomPDF untuk cetak laporan PDF
use Illuminate\Support\Facades\Storage; // Library Storage untuk kelola file foto

class ProductController extends Controller
{
    // ================================================================
    // 1. TAMPILKAN DATA PRODUK (READ)
    // ================================================================
    public function index()
    {
        $products = product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        // Tidak dipakai karena form tambah menggunakan pop-up (Modal)
    }


    // ================================================================
    // 2. SIMPAN PRODUK BARU + UPLOAD FOTO (CREATE)
    // ================================================================
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'deskripsi'   => 'required',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp,jfif|max:5120',
        ]);

        $data = [
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'deskripsi'   => $request->deskripsi,
            'foto'        => null,
        ];

        // Jika admin meng-upload foto, simpan ke storage/app/public/jersey
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jersey', 'public');
        }

        product::create($data);

        return redirect()->route('products.index')->with('success', 'Jersey berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        // Tidak dipakai
    }

    public function edit(string $id)
    {
        // Tidak dipakai karena form edit menggunakan pop-up (Modal)
    }


    // ================================================================
    // 3. UPDATE PRODUK + GANTI FOTO (UPDATE)
    // ================================================================
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'deskripsi'   => 'required',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,webp,jfif|max:5120',
        ]);

        $product = product::findOrFail($id);

        $data = [
            'nama_barang' => $request->nama_barang,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'deskripsi'   => $request->deskripsi,
        ];

        // Jika admin meng-upload foto baru: hapus foto lama, simpan yang baru
        if ($request->hasFile('foto')) {
            if ($product->foto) {
                Storage::disk('public')->delete($product->foto);
            }
            $data['foto'] = $request->file('foto')->store('jersey', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Data jersey berhasil diperbarui!');
    }


    // ================================================================
    // 4. HAPUS PRODUK + HAPUS FOTO (DELETE)
    // ================================================================
    public function destroy(string $id)
    {
        $product = product::findOrFail($id);

        if ($product->foto) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Jersey berhasil dihapus!');
    }


    // ================================================================
    // 5. CETAK LAPORAN KATALOG JERSEY KE PDF
    // ================================================================
    public function cetakPdf()
    {
        $products = product::all();
        $pdf = Pdf::loadView('products.pdf', compact('products'));
        return $pdf->download('laporan-stok-jersey.pdf');
    }
}
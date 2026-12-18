<?php

namespace App\Http\Controllers;

use App\Models\product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    // Menampilkan halaman Kasir & riwayat transaksi terbaru
    public function index()
    {
        $products = product::where('stok', '>', 0)->get();
        $transactions = Transaction::with('product')->latest()->get();
        return view('transactions.index', compact('products', 'transactions'));
    }

    // Menyimpan transaksi penjualan & mengurangi stok produk otomatis
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah'     => 'required|integer|min:1',
        ]);

        $product = product::findOrFail($request->product_id);

        // Cek apakah stok mencukupi
        if ($product->stok < $request->jumlah) {
            return back()->with('error', 'Stok jersey tidak mencukupi! Sisa stok: ' . $product->stok . ' pcs.');
        }

        // Hitung total harga otomatis
        $totalHarga = $product->harga * $request->jumlah;

        // Simpan ke tabel transactions
        Transaction::create([
            'product_id'  => $product->id,
            'jumlah'      => $request->jumlah,
            'total_harga' => $totalHarga,
        ]);

        // Kurangi stok produk di tabel products
        $product->decrement('stok', $request->jumlah);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil! Total: Rp ' . number_format($totalHarga, 0, ',', '.'));
    }

    // Fungsi untuk mencetak struk / nota transaksi berdasarkan ID
          public function cetakStruk($id)
    {
        $transaction = Transaction::with('product')->findOrFail($id);
        $pdf = Pdf::loadView('transactions.struk', compact('transaction'))
              ->setPaper([0, 0, 226.77, 400], 'portrait'); // Ukuran kertas struk 80mm
        return $pdf->stream('struk-transaksi-' . $transaction->id . '.pdf');
    }

    // Fungsi untuk mencetak rekap laporan semua penjualan ke PDF
    public function cetakLaporan()
    {
        $transactions = Transaction::with('product')->latest()->get();
        $pdf = Pdf::loadView('transactions.pdf', compact('transactions'));
        return $pdf->download('laporan-penjualan-jersey.pdf');
    }
    



}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang'); // Contoh: Jersey Home MU 2026
            $table->string('ukuran')->nullable(); // Contoh: S, M, L, XL
            $table->integer('harga');
            $table->integer('stok');
            $table->text('deskripsi'); // Contoh: Bahan Dry-fit, Grade Ori
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

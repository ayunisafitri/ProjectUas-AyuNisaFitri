<?php

namespace App\Controllers;

use App\Models\TransaksiModel;

class Laporan extends BaseController
{
    // =====================
    // Simpan instance model
    // =====================
    protected $transaksiModel;

    public function __construct()
    {
        // Membuat instance TransaksiModel supaya bisa dipakai di semua method
        $this->transaksiModel = new TransaksiModel();
    }

    // =====================
    // Halaman index laporan
    // =====================
    public function index()
    {
        // =====================
        // Laporan Buku yang Dipinjam
        // =====================
        $laporan_pinjam = $this->transaksiModel
            ->select('transaksi.*, users.nama, users.username, buku.judul, buku.stok') // Ambil data transaksi + info user + info buku
            ->join('users', 'users.id = transaksi.user_id')  // Gabungkan tabel user
            ->join('buku', 'buku.id = transaksi.buku_id')    // Gabungkan tabel buku
            ->where('transaksi.status', 'dipinjam')         // Hanya yang statusnya "dipinjam"
            ->orderBy('transaksi.id', 'DESC')               // Urutkan terbaru
            ->findAll();                                    // Ambil semua hasil query

        // =====================
        // Laporan Buku yang Dikembalikan
        // =====================
        $laporan_kembali = $this->transaksiModel
            ->select('transaksi.*, users.nama, users.username, buku.judul, buku.stok') // Ambil data transaksi + info user + info buku
            ->join('users', 'users.id = transaksi.user_id')  // Gabungkan tabel user
            ->join('buku', 'buku.id = transaksi.buku_id')    // Gabungkan tabel buku
            ->where('transaksi.status', 'dikembalikan')     // Hanya yang statusnya "dikembalikan"
            ->orderBy('transaksi.id', 'DESC')               // Urutkan terbaru
            ->findAll();                                    // Ambil semua hasil query

        // =====================
        // Data untuk view
        // =====================
        $data = [
            'laporan_pinjam'  => $laporan_pinjam,
            'laporan_kembali' => $laporan_kembali
        ];

        // Tampilkan view laporan
        echo view('main/header');
        echo view('laporan/index', $data);
        echo view('main/footer');
    }
}

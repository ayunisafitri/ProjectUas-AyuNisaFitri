<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    // =====================
    // Nama tabel database
    // =====================
    protected $table = 'transaksi'; // Tabel transaksi di database

    // =====================
    // Primary key
    // =====================
    protected $primaryKey = 'id'; // Kolom id sebagai kunci utama

    // =====================
    // Kolom yang boleh diisi
    // =====================
    // Hanya kolom ini yang bisa diisi/diubah lewat model
    protected $allowedFields = [
        'user_id',        // ID user yang meminjam buku
        'buku_id',        // ID buku yang dipinjam
        'tanggal_pinjam', // Tanggal mulai pinjam
        'tanggal_kembali',// Tanggal dikembalikan
        'status'          // Status transaksi (misal: 'dipinjam', 'kembali')
    ];

    // =====================
    // Timestamp
    // =====================
    protected $useTimestamps = true;  // Aktifkan otomatis simpan waktu
    protected $createdField  = 'created_at'; // Kolom untuk waktu dibuat
    protected $updatedField  = 'updated_at'; // Kolom untuk waktu diubah

    // =====================
    // Ambil semua transaksi beserta info buku & user
    // =====================
    public function getAllTransaksi()
    {
        return $this->select('transaksi.*, users.nama, users.username, buku.judul, buku.stok') // Pilih semua kolom transaksi + nama & username user + judul & stok buku
                    ->join('users', 'users.id = transaksi.user_id') // Gabungkan tabel users
                    ->join('buku', 'buku.id = transaksi.buku_id')   // Gabungkan tabel buku
                    ->orderBy('transaksi.id', 'DESC')              // Urutkan dari transaksi terbaru
                    ->findAll();                                   // Ambil semua hasil query
    }

    // =====================
    // Ambil transaksi yang masih dipinjam
    // =====================
    public function getDipinjam()
    {
        return $this->select('transaksi.*, users.nama, users.username, buku.judul, buku.stok') // Sama seperti di atas
                    ->join('users', 'users.id = transaksi.user_id') // Gabungkan tabel user
                    ->join('buku', 'buku.id = transaksi.buku_id')   // Gabungkan tabel buku
                    ->where('transaksi.status', 'dipinjam')        // Filter hanya yang statusnya 'dipinjam'
                    ->orderBy('transaksi.id', 'DESC')              // Urutkan terbaru
                    ->findAll();                                   // Ambil semua hasil query
    }
}

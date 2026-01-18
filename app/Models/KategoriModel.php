<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    // =====================
    // Nama tabel database
    // =====================
    // Model ini pakai tabel 'kategori' di database
    protected $table = 'kategori';

    // =====================
    // Primary key
    // =====================
    // Kolom 'id' adalah kunci utama
    protected $primaryKey = 'id';

    // =====================
    // Kolom yang boleh diisi
    // =====================
    // Hanya kolom 'nama_kategori' yang bisa dimasukkan/diubah lewat model
    protected $allowedFields = [
        'nama_kategori'
    ];

    // =====================
    // Timestamp
    // =====================
    // Model ini tidak otomatis mencatat waktu dibuat atau diubah
    // Jika mau otomatis, bisa set $useTimestamps = true
    protected $useTimestamps = false;
}

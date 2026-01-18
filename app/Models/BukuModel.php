<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    // =====================
    // Nama tabel
    // =====================
    protected $table = 'buku';

    // =====================
    // Primary Key
    // =====================
    protected $primaryKey = 'id';

    // =====================
    // Auto Increment
    // =====================
    protected $useAutoIncrement = true;

    // =====================
    // Return type
    // =====================
    protected $returnType = 'array';

    // =====================
    // Kolom yang boleh diisi
    // =====================
    protected $allowedFields = [
        'kategori_id',
        'judul',
        'gambar',    
        'penulis',
        'tahun',
        'stok',
        'created_at'
    ];

    // =====================
    // Timestamp
    // =====================
    protected $useTimestamps = false;

    // =====================
    // Ambil semua buku + kategori
    // =====================
    public function getBukuWithKategori()
    {
        return $this->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->orderBy('buku.id', 'DESC')
            ->findAll();
    }

    // =====================
    // Ambil buku berdasarkan ID
    // =====================
    public function getBukuById($id)
    {
        return $this->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->where('buku.id', $id)
            ->first();
    }
}

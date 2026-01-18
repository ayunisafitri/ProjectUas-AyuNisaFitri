<?php

// Lokasi model UserModel (CodeIgniter 4)
namespace App\Models;

// Memakai Model bawaan CodeIgniter
use CodeIgniter\Model;

// Model ini khusus untuk tabel users
class UserModel extends Model
{
    // =====================
    // NAMA TABEL DATABASE
    // =====================

    // Menentukan tabel yang dipakai oleh model ini
    // Artinya: semua query akan ke tabel "users"
    protected $table = 'users';

    // =====================
    // PRIMARY KEY
    // =====================

    // Menentukan primary key tabel users
    // Biasanya kolom "id"
    protected $primaryKey = 'id';

    // =====================
    // FIELD YANG BOLEH DISIMPAN
    // =====================

    // Kolom-kolom yang diizinkan untuk insert dan update
    // Kalau tidak ada di sini, data tidak akan disimpan
    protected $allowedFields = [
        'nama',      // Nama lengkap user
        'username',  // Username untuk login
        'pass'       // Password (sudah di-hash)
    ];

    // =====================
    // TIMESTAMP
    // =====================

    // Menentukan apakah model ini memakai created_at & updated_at
    // false artinya tabel users TIDAK punya kolom tersebut
    protected $useTimestamps = false;
}

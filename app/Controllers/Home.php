<?php

// Lokasi controller (CodeIgniter 4)
// File ini bernama Home Controller
namespace App\Controllers;

// Home controller biasanya jadi halaman awal (root)
class Home extends BaseController
{
    public function index()
    {
        // =====================
        // CEK APAKAH USER SUDAH LOGIN
        // =====================

        // Mengecek session 'logged_in'
        // Kalau tidak ada atau nilainya false
        // artinya user BELUM LOGIN
        if (!session()->get('logged_in')) {

            // Kalau belum login,
            // user langsung diarahkan ke halaman login
            return redirect()->to(base_url('Auth/login'));
        }

        // =====================
        // JIKA SUDAH LOGIN
        // =====================

        // Kalau session 'logged_in' ada dan bernilai true,
        // artinya user sudah login
        // Maka user diarahkan ke halaman Dashboard
        return redirect()->to(base_url('Dashboard'));
    }
}

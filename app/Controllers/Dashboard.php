<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KategoriModel;
use App\Models\BukuModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    // =====================
    // Simpan instance model
    // =====================
    // Supaya model bisa dipakai di semua method
    protected $userModel;
    protected $kategoriModel;
    protected $bukuModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kategoriModel = new KategoriModel();
        $this->bukuModel = new BukuModel();
        $this->transaksiModel = new TransaksiModel();
    }

    // =====================
    // HALAMAN DASHBOARD
    // =====================
    public function index()
    {
        // Proteksi halaman, harus login dulu
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        // Ambil data statistik untuk dashboard
        $data = [
            'totalUser'     => $this->userModel->countAll(),             // Jumlah user
            'totalKategori' => $this->kategoriModel->countAll(),         // Jumlah kategori
            'totalBuku'     => $this->bukuModel->countAll(),             // Jumlah buku
            'totalPinjam'   => $this->transaksiModel                     // Jumlah transaksi yang masih dipinjam
                                    ->where('status', 'dipinjam')
                                    ->countAllResults()
        ];

        // Tampilkan view dashboard
        echo view('main/header');
        echo view('dashboard/index', $data);
        echo view('main/footer');
    }
}

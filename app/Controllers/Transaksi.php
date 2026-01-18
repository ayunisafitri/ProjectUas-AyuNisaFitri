<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\BukuModel;
use App\Models\UserModel;

class Transaksi extends BaseController
{
    // =====================
    // Simpan instance model
    // =====================
    protected $transaksiModel;
    protected $bukuModel;
    protected $userModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->bukuModel      = new BukuModel();
        $this->userModel      = new UserModel();
    }

    // =====================
    // HALAMAN PINJAM BUKU
    // =====================
    public function pinjamBuku()
    {
        // Ambil data untuk form dan daftar transaksi yang masih dipinjam
        $data = [
            'users'     => $this->userModel->findAll(),  // Semua user
            'buku'      => $this->bukuModel->findAll(),  // Semua buku
            'transaksi' => $this->transaksiModel->getDipinjam(), // Transaksi aktif
            'success'   => $this->request->getGet('success'),    // Pesan sukses dari URL
            'error'     => $this->request->getGet('error')       // Pesan error dari URL
        ];

        // Tampilkan view pinjam buku
        echo view('main/header');
        echo view('transaksi/pinjam_buku', $data);
        echo view('main/footer');
    }

    // =====================
    // PROSES PINJAM BUKU
    // =====================
    public function prosesPinjam()
    {
        $bukuId = $this->request->getPost('buku_id');       // ID buku dari form
        $userId = $this->request->getPost('user_id');       // ID user dari form
        $tanggal = $this->request->getPost('tanggal_pinjam'); // Tanggal pinjam

        $buku = $this->bukuModel->find($bukuId); // Ambil info buku

        // Cek stok buku
        if (!$buku || $buku['stok'] < 1) {
            return redirect()->to(base_url('Transaksi/PinjamBuku?error=Stok buku tidak cukup'));
        }

        // Simpan transaksi baru
        $this->transaksiModel->insert([
            'user_id'       => $userId,
            'buku_id'       => $bukuId,
            'tanggal_pinjam'=> $tanggal,
            'status'        => 'dipinjam' // Sesuai enum database
        ]);

        // Kurangi stok buku
        $this->bukuModel->update($bukuId, ['stok' => $buku['stok'] - 1]);

        return redirect()->to(base_url('Transaksi/PinjamBuku?success=Buku berhasil dipinjam'));
    }

    // =====================
    // HALAMAN KEMBALIKAN BUKU
    // =====================
    public function kembalikanBuku()
    {
        // Ambil transaksi yang masih dipinjam
        $data = [
            'transaksi' => $this->transaksiModel->getDipinjam(),
            'success'   => $this->request->getGet('success'),
            'error'     => $this->request->getGet('error')
        ];

        // Tampilkan view kembalikan buku
        echo view('main/header');
        echo view('transaksi/kembali', $data);
        echo view('main/footer');
    }

    // =====================
    // PROSES KEMBALIKAN BUKU
    // =====================
    public function prosesKembali($id)
    {
        $transaksi = $this->transaksiModel->find($id); // Ambil transaksi berdasarkan ID

        // Cek apakah transaksi valid
        if (!$transaksi) {
            return redirect()->to(base_url('Transaksi/KembalikanBuku?error=Transaksi tidak ditemukan'));
        }

        // Cek apakah buku sudah dikembalikan
        if ($transaksi['status'] === 'dikembalikan') {
            return redirect()->to(base_url('Transaksi/KembalikanBuku?error=Buku sudah dikembalikan'));
        }

        $buku = $this->bukuModel->find($transaksi['buku_id']); // Ambil data buku

        // Update status transaksi menjadi 'dikembalikan' & tanggal kembali
        $this->transaksiModel->update($id, [
            'status' => 'dikembalikan',
            'tanggal_kembali' => date('Y-m-d')
        ]);

        // Tambah stok buku karena sudah dikembalikan
        $this->bukuModel->update($buku['id'], ['stok' => $buku['stok'] + 1]);

        return redirect()->to(base_url('Transaksi/KembalikanBuku?success=Buku berhasil dikembalikan'));
    }
}

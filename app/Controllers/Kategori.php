<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    // Menyimpan KategoriModel agar bisa dipakai di semua fungsi
    protected $kategoriModel;

    // Constructor dijalankan otomatis saat controller dipanggil
    public function __construct()
    {
        // Menyiapkan KategoriModel
        $this->kategoriModel = new KategoriModel();
    }

    // =====================
    // HALAMAN LIST KATEGORI
    // =====================
    public function index()
    {
        // Proteksi halaman
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        // Ambil semua data kategori dari database
        $data['kategori'] = $this->kategoriModel->orderBy('id', 'DESC')->findAll();

        // Tampilkan view
        echo view('main/header');
        echo view('kategori/index', $data);
        echo view('main/footer');
    }

    // =====================
    // FORM TAMBAH KATEGORI
    // =====================
    public function add()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        echo view('main/header');
        echo view('kategori/form');
        echo view('main/footer');
    }

    // =====================
    // PROSES SIMPAN KATEGORI
    // =====================
    public function proses()
    {
        $this->kategoriModel->insert([
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ]);

        return redirect()->to(base_url('Kategori'))
                         ->with('success', 'Kategori berhasil ditambahkan');
    }

    // =====================
    // FORM EDIT KATEGORI
    // =====================
    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        $data['kategori'] = $this->kategoriModel->find($id);

        echo view('main/header');
        echo view('kategori/form_edit', $data);
        echo view('main/footer');
    }

    // =====================
    // PROSES UPDATE KATEGORI
    // =====================
    public function update($id)
    {
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ];

        $this->kategoriModel->update($id, $data);

        return redirect()->to(base_url('Kategori'))
                         ->with('success', 'Kategori berhasil diupdate');
    }

    // =====================
    // HAPUS KATEGORI
    // =====================
    public function delete($id)
    {
        $this->kategoriModel->delete($id);

        return redirect()->to(base_url('Kategori'))
                         ->with('success', 'Kategori berhasil dihapus');
    }
}

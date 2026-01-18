<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;

class Buku extends BaseController
{
    protected $bukuModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->bukuModel     = new BukuModel();
        $this->kategoriModel = new KategoriModel();
    }

    // =====================
    // List semua buku
    // =====================
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        $data['buku'] = $this->bukuModel->getBukuWithKategori();

        echo view('main/header');
        echo view('buku/index', $data);
        echo view('main/footer');
    }

    // =====================
    // Form tambah buku
    // =====================
    public function add()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        $data['kategori'] = $this->kategoriModel->findAll();

        echo view('main/header');
        echo view('buku/form', $data);
        echo view('main/footer');
    }

    // =====================
    // Simpan buku baru
    // =====================
    public function proses()
    {
        $gambar = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($gambar && $gambar->isValid()) {
            $namaGambar = $gambar->getRandomName();
            $gambar->move('uploads/buku', $namaGambar);
        }

        $this->bukuModel->insert([
            'kategori_id' => $this->request->getPost('kategori_id'),
            'judul'       => $this->request->getPost('judul'),
            'gambar'      => $namaGambar,
            'penulis'     => $this->request->getPost('penulis'),
            'tahun'       => $this->request->getPost('tahun'),
            'stok'        => $this->request->getPost('stok'),
        ]);

        return redirect()->to(base_url('Buku'))
            ->with('success', 'Buku berhasil ditambahkan');
    }

    // =====================
    // Form edit buku
    // =====================
    public function edit($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        $data['buku']     = $this->bukuModel->getBukuById($id);
        $data['kategori'] = $this->kategoriModel->findAll();

        echo view('main/header');
        echo view('buku/form_edit', $data);
        echo view('main/footer');
    }

    // =====================
    // Update data buku
    // =====================
    public function update($id)
    {
        $buku = $this->bukuModel->find($id);

        $gambar = $this->request->getFile('gambar');
        $namaGambar = $buku['gambar'];

        if ($gambar && $gambar->isValid()) {
            // hapus gambar lama
            if ($namaGambar && file_exists('uploads/buku/' . $namaGambar)) {
                unlink('uploads/buku/' . $namaGambar);
            }

            $namaGambar = $gambar->getRandomName();
            $gambar->move('uploads/buku', $namaGambar);
        }

        $this->bukuModel->update($id, [
            'kategori_id' => $this->request->getPost('kategori_id'),
            'judul'       => $this->request->getPost('judul'),
            'gambar'      => $namaGambar,
            'penulis'     => $this->request->getPost('penulis'),
            'tahun'       => $this->request->getPost('tahun'),
            'stok'        => $this->request->getPost('stok'),
        ]);

        return redirect()->to(base_url('Buku'))
            ->with('success', 'Buku berhasil diupdate');
    }

    // =====================
    // Hapus buku
    // =====================
    public function delete($id)
    {
        $buku = $this->bukuModel->find($id);

        if ($buku && $buku['gambar'] && file_exists('uploads/buku/' . $buku['gambar'])) {
            unlink('uploads/buku/' . $buku['gambar']);
        }

        $this->bukuModel->delete($id);

        return redirect()->to(base_url('Buku'))
            ->with('success', 'Buku berhasil dihapus');
    }
}

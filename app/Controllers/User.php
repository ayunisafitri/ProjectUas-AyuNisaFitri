<?php

// Lokasi controller User (CodeIgniter 4)
namespace App\Controllers;

// Memanggil UserModel untuk akses data user di database
use App\Models\UserModel;

// Controller User untuk CRUD data user
class User extends BaseController
{
    // Menyimpan UserModel agar bisa dipakai di semua fungsi
    protected $userModel;

    // Constructor dijalankan otomatis saat controller dipanggil
    public function __construct()
    {
        // Menyiapkan UserModel
        $this->userModel = new UserModel();
    }

    // =====================
    // HALAMAN LIST USER
    // =====================
    public function index()
    {
        // =====================
        // CEK LOGIN
        // =====================

        // Kalau belum login, user tidak boleh mengakses halaman ini
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        // Mengambil semua data user dari database
        $data['users'] = $this->userModel->findAll();

        // Menampilkan halaman list user
        echo view('main/header');
        echo view('user/index', $data);
        echo view('main/footer');
    }

    // =====================
    // FORM TAMBAH USER
    // =====================
    public function add()
    {
        // Proteksi halaman tambah user
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        // Menampilkan form tambah user
        echo view('main/header');
        echo view('user/form');
        echo view('main/footer');
    }

    // =====================
    // PROSES SIMPAN USER BARU
    // =====================
    public function proses()
    {
        // Menyimpan user baru ke database
        $this->userModel->insert([

            // Nama lengkap user dari form
            'nama'     => $this->request->getPost('nama'),

            // Username user
            'username' => $this->request->getPost('username'),

            // Password dikunci (di-hash) agar aman
            'pass'     => password_hash(
                $this->request->getPost('pass'),
                PASSWORD_DEFAULT
            )
        ]);

        // Setelah berhasil menambah user
        return redirect()->to(base_url('User'))
                         ->with('success', 'User berhasil ditambahkan');
    }

    // =====================
    // FORM EDIT USER
    // =====================
    public function edit($id)
    {
        // Proteksi login
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('Auth/login'));
        }

        // Mengambil data user berdasarkan ID
        $data['user'] = $this->userModel->find($id);

        // Menampilkan form edit user dengan data lama
        echo view('main/header');
        echo view('user/form_edit', $data);
        echo view('main/footer');
    }

    // =====================
    // PROSES UPDATE USER
    // =====================
    public function update($id)
    {
        // Data dasar yang akan diupdate
        $data = [
            // Update nama user
            'nama'     => $this->request->getPost('nama'),

            // Update username
            'username' => $this->request->getPost('username'),
        ];

        // Kalau field password diisi
        // artinya user ingin mengganti password
        if ($this->request->getPost('pass')) {

            // Password baru dikunci (di-hash)
            $data['pass'] = password_hash(
                $this->request->getPost('pass'),
                PASSWORD_DEFAULT
            );
        }

        // Update data user berdasarkan ID
        $this->userModel->update($id, $data);

        // Kembali ke halaman list user
        return redirect()->to(base_url('User'))
                         ->with('success', 'User berhasil diupdate');
    }

    // =====================
    // HAPUS USER
    // =====================
    public function delete($id)
    {
        // Menghapus user berdasarkan ID
        $this->userModel->delete($id);

        // Kembali ke halaman list user
        return redirect()->to(base_url('User'))
                         ->with('success', 'User berhasil dihapus');
    }
}

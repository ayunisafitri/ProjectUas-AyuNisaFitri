<?php

namespace App\Controllers;

// Memanggil UserModel untuk akses tabel users
use App\Models\UserModel;

// Controller Auth menangani LOGIN, REGISTER, dan LOGOUT
class Auth extends BaseController
{
    // Properti untuk menampung model user
    protected $userModel;

    // Constructor otomatis dijalankan saat controller dipanggil
    public function __construct()
    {
        // Inisialisasi UserModel
        $this->userModel = new UserModel();
    }

    // =====================
    // HALAMAN LOGIN
    // =====================
    public function login()
    {
        /*
        | Jika user sudah login
        | tidak boleh buka halaman login lagi
        | langsung diarahkan ke dashboard
        */
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('Dashboard'));
        }

        // Menampilkan view login
        return view('auth/login');
    }

    // =====================
    // PROSES LOGIN
    // =====================
    public function prosesLogin()
    {
        // Ambil input dari form login
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('pass'); // sesuai nama field database

        // Cari user berdasarkan username
        $user = $this->userModel
            ->where('username', $username)
            ->first();

        /*
        | Jika username tidak ditemukan di database
        | login langsung gagal
        */
        if (!$user) {
            return redirect()->back()
                             ->with('error', 'Username tidak ditemukan');
        }

        /*
        | Cek kecocokan password
        | password_verify membandingkan password input
        | dengan password hash di database
        */
        if (!password_verify($password, $user['pass'])) {
            return redirect()->back()
                             ->with('error', 'Password salah');
        }

        /*
        | Jika username & password benar
        | simpan data user ke session
        */
        session()->set([
            'user_id'   => $user['id'],       // ID user
            'nama'      => $user['nama'],     // Nama lengkap
            'username'  => $user['username'], // Username
            'logged_in' => true               // Penanda sudah login
        ]);

        // Setelah login berhasil → masuk dashboard
        return redirect()->to(base_url('Dashboard'));
    }

    // =====================
    // HALAMAN REGISTER
    // =====================
    public function register()
    {
        // Menampilkan form register
        return view('auth/register');
    }

    // =====================
    // PROSES REGISTER
    // =====================
    public function prosesRegister()
    {
        // Ambil username dari input
        $username = $this->request->getPost('username');

        /*
        | Cek apakah username sudah dipakai
        | Jika ada → registrasi ditolak
        */
        if ($this->userModel->where('username', $username)->first()) {
            return redirect()->back()
                             ->with('error', 'Username sudah digunakan');
        }

        /*
        | Simpan data user baru ke database
        | Password di-hash agar aman
        */
        $this->userModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'username' => $username,
            'pass'     => password_hash(
                $this->request->getPost('pass'),
                PASSWORD_DEFAULT
            )
        ]);

        /*
        | Jika berhasil register
        | arahkan ke halaman login
        */
        return redirect()
            ->to(base_url('Auth/login'))
            ->with('success', 'Registrasi berhasil, silakan login');
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout()
    {
        /*
        | Menghapus semua session
        | User dianggap logout
        */
        session()->destroy();

        // Kembali ke halaman login
        return redirect()->to(base_url('Auth/login'));
    }
}

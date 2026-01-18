<?php

if (!isset($_SESSION['nama'])) {
    $_SESSION['nama'] = 'Admin Perpustakaan'; 
}

 $userNama = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'User';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | PERPUSTAKAAN DIGITAL</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- AdminLTE (Untuk layout dasar sidebar & js) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/header.css') ?>">

  
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">

<!-- Navbar Atas -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Tombol sidebar -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars text-secondary"></i>
      </a>
    </li>
  </ul>

  <!-- Info user & logout -->
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <span class="nav-link font-weight-bold"> 
        <i class="fas fa-user-circle navbar-user-icon"></i> <?= esc($userNama) ?>
      </span>
    </li>
    <li class="nav-item">
      <a href="<?= base_url('Auth/logout') ?>" class="nav-link text-danger font-weight-bold">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </li>
  </ul>
</nav>
<!-- /.navbar -->

<!-- Sidebar Kiri -->
<aside class="main-sidebar sidebar-light-primary elevation-2">
  <!-- Logo / Judul APP -->
  <a href="<?= base_url('Dashboard') ?>" class="brand-link">
    <!-- Logo Font Icon -->
    <div class="brand-logo-icon">
        <i class="fas fa-book-open"></i>
    </div>
    <span class="brand-text font-weight-light">PERPUSTAKAAN</span>
  </a>

  <div class="sidebar">

    <!-- User Panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <!-- Menggunakan Font Icon Avatar agar konsisten -->
        <div style="width: 35px; height: 35px; background: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-user"></i>
        </div>
      </div>
      <div class="info">
        <a href="#" class="d-block" style="color: var(--primary-color); font-weight: 600;">Mini PROJEK</a>
      </div>
    </div>

    <!-- Sidebar Search -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Cari Menu..." aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Dashboard -->
        <li class="nav-item">
          <a href="<?= base_url('Dashboard') ?>" class="nav-link active">
            <i class="nav-icon fas fa-home"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <!-- User -->
        <li class="nav-item">
          <a href="<?= base_url('User') ?>" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>User</p>
          </a>
        </li>

        <!-- Kategori -->
        <li class="nav-item">
          <a href="<?= base_url('Kategori') ?>" class="nav-link">
            <i class="nav-icon fas fa-layer-group"></i>
            <p>Kategori</p>
          </a>
        </li>

        <!-- Buku -->
        <li class="nav-item">
          <a href="<?= base_url('Buku') ?>" class="nav-link">
            <i class="nav-icon fas fa-book"></i>
            <p>Buku</p>
          </a>
        </li>

        <!-- Transaksi (Submenu) -->
        <li class="nav-item has-treeview">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-exchange-alt"></i>
            <p>
              Transaksi
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?= base_url('Transaksi/PinjamBuku') ?>" class="nav-link">
                <p>Pinjam Buku</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('Transaksi/KembalikanBuku') ?>" class="nav-link">
                <p>Pengembalian</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Laporan -->
        <li class="nav-item">
          <a href="<?= base_url('Laporan') ?>" class="nav-link">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Laporan</p>
          </a>
        </li>

      </ul>
    </nav>
    <!-- /.menu navigasi -->
  </div>
</aside>
<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Data User</h1>
                </div>

                <!-- Breadcrumb / penunjuk lokasi halaman -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">User</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================
         ISI HALAMAN
         ===================== -->
    <div class="content">
        <div class="container-fluid">
            
            <!-- Card Modern -->
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-body p-4">
                    
                    <!-- =====================
                         JUDUL + TOMBOL TAMBAH
                         ===================== -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="card-title m-0" style="color: #333; font-size: 1.25rem;">Daftar Pengguna</h3>
                            <small class="text-muted">Kelola data anggota perpustakaan</small>
                        </div>
                        <!-- Tombol Tambah dengan Gaya Outline Modern -->
                        <a href="<?= base_url('User/add') ?>" class="btn border-0 shadow-sm text-white" 
                           style="background-color: var(--primary-color); padding: 8px 20px; font-weight: 500; border-radius: 6px;">
                            <i class="fas fa-plus-circle mr-1"></i> Tambah User
                        </a>
                    </div>

                    <!-- =====================
                         TABEL DATA USER
                         ===================== -->
                    <div class="table-responsive">
                        <table class="table table-hover" style="border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr>
                                    <th style="background-color: var(--primary-color); color: white; border-top-left-radius: 8px; padding: 12px; border: none;">No</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Nama Lengkap</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Username</th>
                                    <th style="background-color: var(--primary-color); color: white; text-align: center; border-top-right-radius: 8px; padding: 12px; border: none; width: 20%;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($users)): ?>
                                    <?php $no = 1; foreach ($users as $u): ?>
                                        <tr style="background-color: #fff; transition: 0.2s;">
                                            <td class="align-middle text-center" style="border-bottom: 1px solid #f0f0f0;"><?= $no++ ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <div style="font-weight: 600; color: #333;">
                                                    <i class="fas fa-user-circle mr-2" style="color: #ddd;"></i>
                                                    <?= esc($u['nama']) ?>
                                                </div>
                                            </td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0; color: #666;">
                                                <span style="background: #f8d7da; color: #8a1c1c; padding: 4px 10px; border-radius: 12px; font-size: 0.85rem;">
                                                    @<?= esc($u['username']) ?>
                                                </span>
                                            </td>
                                            <td class="align-middle text-center" style="border-bottom: 1px solid #f0f0f0;">
                                                <div class="btn-group">
                                                    <!-- Tombol Edit (Warna Kuning/Orange Flat) -->
                                                    <a href="<?= base_url('User/edit/'.$u['id']) ?>" class="btn shadow-none" 
                                                       style="color: #f39c12; border: 1px solid #f39c12; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem;"
                                                       title="Edit Data">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <!-- Tombol Hapus (Warna Merah Flat) -->
                                                    <a href="<?= base_url('User/delete/'.$u['id']) ?>" class="btn shadow-none" 
                                                       style="color: #e74c3c; border: 1px solid #e74c3c; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; margin-left: 5px;"
                                                       onclick="return confirm('Yakin ingin menghapus data user ini?');"
                                                       title="Hapus Data">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div style="color: #ccc;">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p class="mb-0">Data user belum tersedia</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
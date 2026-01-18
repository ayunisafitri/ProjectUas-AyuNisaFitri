<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul Halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Data Buku</h1>
                </div>

                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Buku</li>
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

                    <!-- Judul + Tombol Tambah -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="card-title m-0" style="color: #333; font-size: 1.25rem;">Daftar Buku</h3>
                            <small class="text-muted">Kelola koleksi buku perpustakaan</small>
                        </div>
                        <!-- Tombol Tambah -->
                        <a href="<?= base_url('Buku/add') ?>" class="btn border-0 shadow-sm text-white" 
                           style="background-color: var(--primary-color); padding: 8px 20px; font-weight: 500; border-radius: 6px;">
                            <i class="fas fa-plus-circle mr-1"></i> Tambah Buku
                        </a>
                    </div>

                    <!-- TABEL DATA -->
                    <div class="table-responsive">
                        <table class="table table-hover" style="border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr>
                                    <th style="background-color: var(--primary-color); color: white; border-top-left-radius: 8px; padding: 12px; border: none; width: 5%;">No</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none; width: 10%;">Gambar</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Judul Buku</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Penulis</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Kategori</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none; width: 8%;">Tahun</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none; width: 8%;">Stok</th>
                                    <th style="background-color: var(--primary-color); color: white; text-align: center; border-top-right-radius: 8px; padding: 12px; border: none; width: 12%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($buku)): $no = 1; foreach ($buku as $b): ?>
                                    <tr style="background-color: #fff; transition: 0.2s;">
                                        <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= $no++ ?></td>

                                        <!-- Gambar Buku -->
                                        <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                            <?php if (!empty($b['gambar'])): ?>
                                                <img src="<?= base_url('uploads/buku/' . $b['gambar']) ?>"
                                                     class="rounded shadow-sm" 
                                                     style="width: 50px; height: 70px; object-fit: cover; border: 1px solid #eee;">
                                            <?php else: ?>
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 70px; margin: 0 auto; color: #ccc;">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>

                                        <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                            <div style="font-weight: 600; color: #333;">
                                                <?= esc($b['judul']) ?>
                                            </div>
                                        </td>

                                        <td class="align-middle" style="border-bottom: 1px solid #f0f0f0; color: #555;">
                                            <?= esc($b['penulis']) ?>
                                        </td>

                                        <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                            <span style="background: #f8d7da; color: #8a1c1c; padding: 4px 10px; border-radius: 12px; font-size: 0.85rem;">
                                                <?= esc($b['nama_kategori']) ?>
                                            </span>
                                        </td>

                                        <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                            <?= esc($b['tahun']) ?>
                                        </td>

                                        <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                            <?php if($b['stok'] > 0): ?>
                                                <span style="background: #d4edda; color: #155724; padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                                                    <?= esc($b['stok']) ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="background: #f8d7da; color: #721c24; padding: 4px 10px; border-radius: 12px; font-weight: bold;">
                                                    0
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                            <div class="btn-group">
                                                <!-- Tombol Edit -->
                                                <a href="<?= base_url('Buku/edit/' . $b['id']) ?>" class="btn shadow-none" 
                                                   style="color: #f39c12; border: 1px solid #f39c12; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem;"
                                                   title="Edit Buku">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <!-- Tombol Hapus -->
                                                <a href="<?= base_url('Buku/delete/' . $b['id']) ?>" class="btn shadow-none" 
                                                   style="color: #e74c3c; border: 1px solid #e74c3c; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; margin-left: 5px;"
                                                   onclick="return confirm('Yakin ingin menghapus buku ini?');"
                                                   title="Hapus Buku">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div style="color: #ccc;">
                                                <i class="fas fa-book fa-3x mb-3"></i>
                                                <p class="mb-0">Data buku belum tersedia</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul Halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Data Kategori</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Kategori</li>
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
                            <h3 class="card-title m-0" style="color: #333; font-size: 1.25rem;">Daftar Kategori</h3>
                            <small class="text-muted">Kelola jenis atau kategori buku</small>
                        </div>
                        <!-- Tombol Tambah -->
                        <a href="<?= base_url('Kategori/add') ?>" class="btn border-0 shadow-sm text-white" 
                           style="background-color: var(--primary-color); padding: 8px 20px; font-weight: 500; border-radius: 6px;">
                            <i class="fas fa-plus-circle mr-1"></i> Tambah Kategori
                        </a>
                    </div>

                    <!-- Tabel -->
                    <div class="table-responsive">
                        <table class="table table-hover" style="border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr>
                                    <th style="background-color: var(--primary-color); color: white; border-top-left-radius: 8px; padding: 12px; border: none;">No</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Nama Kategori</th>
                                    <th style="background-color: var(--primary-color); color: white; text-align: center; border-top-right-radius: 8px; padding: 12px; border: none; width: 20%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($kategori)): ?>
                                    <?php $no=1; foreach($kategori as $k): ?>
                                        <tr style="background-color: #fff; transition: 0.2s;">
                                            <td class="align-middle text-center" style="border-bottom: 1px solid #f0f0f0;"><?= $no++ ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <div style="font-weight: 600; color: #333;">
                                                    <i class="fas fa-tag mr-2" style="color: var(--primary-color);"></i>
                                                    <?= esc($k['nama_kategori']) ?>
                                                </div>
                                            </td>
                                            <td class="align-middle text-center" style="border-bottom: 1px solid #f0f0f0;">
                                                <div class="btn-group">
                                                    <!-- Tombol Edit -->
                                                    <a href="<?= base_url('Kategori/edit/'.$k['id']) ?>" class="btn shadow-none" 
                                                       style="color: #f39c12; border: 1px solid #f39c12; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem;"
                                                       title="Edit Kategori">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <!-- Tombol Hapus -->
                                                    <a href="<?= base_url('Kategori/delete/'.$k['id']) ?>" class="btn shadow-none" 
                                                       style="color: #e74c3c; border: 1px solid #e74c3c; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; margin-left: 5px;"
                                                       onclick="return confirm('Yakin ingin menghapus kategori ini?');"
                                                       title="Hapus Kategori">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-5">
                                            <div style="color: #ccc;">
                                                <i class="fas fa-tags fa-3x mb-3"></i>
                                                <p class="mb-0">Data kategori belum tersedia</p>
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
<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Pengembalian Buku</h1>
                </div>

                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#" style="color: #555;">Transaksi</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Pengembalian</li>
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

            <!-- PESAN SUKSES / ERROR -->
            <?php if(!empty($success)): ?>
                <div class="alert alert-success border-0 shadow-sm mb-4" style="background-color: #d4edda; color: #155724;">
                    <i class="fas fa-check-circle mr-2"></i> <?= esc($success) ?>
                </div>
            <?php endif; ?>
            <?php if(!empty($error)): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4" style="background-color: #f8d7da; color: #721c24;">
                    <i class="fas fa-exclamation-circle mr-2"></i> <?= esc($error) ?>
                </div>
            <?php endif; ?>

            <!-- TABEL BUKU YANG HARUS DIKEMBALIKAN -->
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-body p-4">
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mr-3" 
                             style="width: 50px; height: 50px; background-color: #f8d7da; color: var(--primary-color);">
                            <i class="fas fa-undo"></i>
                        </div>
                        <div>
                            <h3 class="card-title m-0" style="color: #333; font-size: 1.1rem;">Proses Pengembalian</h3>
                            <small class="text-muted">Daftar buku yang sedang dipinjam dan perlu dikembalikan</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover" style="border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr>
                                    <th style="background-color: var(--primary-color); color: white; border-top-left-radius: 8px; padding: 12px; border: none; width: 5%;">No</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">User</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Buku</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Tanggal Pinjam</th>
                                    <th style="background-color: var(--primary-color); color: white; text-align: center; padding: 12px; border: none; width: 15%;">Status</th>
                                    <th style="background-color: var(--primary-color); color: white; text-align: center; border-top-right-radius: 8px; padding: 12px; border: none; width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($transaksi)): $no=1; ?>
                                    <?php foreach($transaksi as $t): 
                                        $status = strtolower($t['status']);
                                    ?>
                                        <tr style="background-color: #fff; transition: 0.2s;">
                                            <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= $no++ ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <div style="font-weight: 500; color: #333;">
                                                    <?= esc($t['nama']) ?>
                                                </div>
                                            </td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <?= esc($t['judul']) ?>
                                            </td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <?= esc($t['tanggal_pinjam']) ?>
                                            </td>
                                            <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <?php 
                                                    if($status == 'dipinjam'){
                                                        echo '<span style="background-color: #f8d7da; color: #8a1c1c; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;"><i class="fas fa-clock mr-1"></i> Dipinjam</span>';
                                                    } else {
                                                        echo '<span style="background-color: #d4edda; color: #155724; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;"><i class="fas fa-check mr-1"></i> Dikembalikan</span>';
                                                    }
                                                ?>
                                            </td>
                                            <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <?php if($status == 'dipinjam'): ?>
                                                    <a href="<?= base_url('Transaksi/KembalikanBuku/proses/'.$t['id']) ?>"
                                                       class="btn shadow-none" 
                                                       style="color: #28a745; border: 1px solid #28a745; padding: 6px 12px; border-radius: 4px; font-size: 0.85rem; font-weight: 500;"
                                                       onclick="return confirm('Yakin ingin mengembalikan buku ini?')">
                                                       <i class="fas fa-check-circle"></i> Kembalikan
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted small">Selesai</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div style="color: #ccc;">
                                                <i class="fas fa-box-open fa-3x mb-3"></i>
                                                <p class="mb-0">Tidak ada buku untuk dikembalikan saat ini</p>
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
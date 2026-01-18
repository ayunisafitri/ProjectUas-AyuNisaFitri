<div class="content-wrapper">
    <!-- ===================== HEADER HALAMAN ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Laporan Transaksi</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Laporan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================== ISI HALAMAN ===================== -->
    <div class="content">
        <div class="container-fluid">

            <!-- Card Laporan Pinjam -->
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-body p-4">
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mr-3" 
                             style="width: 40px; height: 40px; background-color: #f8d7da; color: var(--primary-color);">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <h3 class="card-title m-0" style="color: #333; font-size: 1.1rem;">Laporan Peminjaman</h3>
                            <small class="text-muted">Data buku yang sedang atau pernah dipinjam</small>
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
                                    <th style="background-color: var(--primary-color); color: white; text-align: center; border-top-right-radius: 8px; padding: 12px; border: none; width: 15%;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($laporan_pinjam)): $no=1; ?>
                                    <?php foreach($laporan_pinjam as $t): ?>
                                        <tr style="background-color: #fff; transition: 0.2s;">
                                            <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= $no++ ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <div style="font-weight: 500; color: #333;"><?= esc($t['nama']) ?></div>
                                            </td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= esc($t['judul']) ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= esc($t['tanggal_pinjam']) ?></td>
                                            <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <?php 
                                                    $status = strtolower($t['status']);
                                                    if($status == 'dipinjam'){
                                                        echo '<span style="background-color: #f8d7da; color: #8a1c1c; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;"><i class="fas fa-clock mr-1"></i> Dipinjam</span>';
                                                    } else {
                                                        echo '<span style="background-color: #d4edda; color: #155724; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;"><i class="fas fa-check mr-1"></i> Dikembalikan</span>';
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div style="color: #ccc;">
                                                <i class="fas fa-folder-open fa-3x mb-3"></i>
                                                <p class="mb-0">Belum ada data pinjam</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Card Laporan Pengembalian -->
            <div class="card border-0 shadow-sm rounded-lg mt-4">
                <div class="card-body p-4">
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mr-3" 
                             style="width: 40px; height: 40px; background-color: #d4edda; color: #155724;">
                            <i class="fas fa-history"></i>
                        </div>
                        <div>
                            <h3 class="card-title m-0" style="color: #333; font-size: 1.1rem;">Laporan Pengembalian</h3>
                            <small class="text-muted">Riwayat buku yang telah dikembalikan</small>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover" style="border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr>
                                    <th style="background-color: var(--primary-color); color: white; border-top-left-radius: 8px; padding: 12px; border: none; width: 5%;">No</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">User</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Buku</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Tgl Pinjam</th>
                                    <th style="background-color: var(--primary-color); color: white; padding: 12px; border: none;">Tgl Kembali</th>
                                    <th style="background-color: var(--primary-color); color: white; text-align: center; border-top-right-radius: 8px; padding: 12px; border: none; width: 15%;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($laporan_kembali)): $no=1; ?>
                                    <?php foreach($laporan_kembali as $t): ?>
                                        <tr style="background-color: #fff; transition: 0.2s;">
                                            <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= $no++ ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <div style="font-weight: 500; color: #333;"><?= esc($t['nama']) ?></div>
                                            </td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= esc($t['judul']) ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;"><?= esc($t['tanggal_pinjam']) ?></td>
                                            <td class="align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <span style="color: var(--primary-color); font-weight: 500;"><?= esc($t['tanggal_kembali']) ?></span>
                                            </td>
                                            <td class="text-center align-middle" style="border-bottom: 1px solid #f0f0f0;">
                                                <span style="background-color: #d4edda; color: #155724; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">Selesai</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <div style="color: #ccc;">
                                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                                <p class="mb-0">Belum ada data pengembalian</p>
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
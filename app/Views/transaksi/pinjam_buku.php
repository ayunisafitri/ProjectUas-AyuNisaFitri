<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Pinjam Buku</h1>
                </div>

                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#" style="color: #555;">Transaksi</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Pinjam</li>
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

            <!-- FORM PINJAM BUKU -->
            <div class="card border-0 shadow-sm rounded-lg mb-4">
                <div class="card-body p-4">
                    
                    <!-- Header Form -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mr-3" 
                             style="width: 50px; height: 50px; background-color: #f8d7da; color: var(--primary-color);">
                            <i class="fas fa-hand-holding"></i>
                        </div>
                        <div>
                            <h3 class="card-title m-0" style="color: #333; font-size: 1.1rem;">Form Peminjaman</h3>
                            <small class="text-muted">Input data transaksi peminjaman buku</small>
                        </div>
                    </div>

                    <form method="post" action="<?= base_url('Transaksi/PinjamBuku/proses') ?>">
                        
                        <div class="row">
                            <!-- Pilih User -->
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Pilih User</label>
                                    <div class="input-group-wrapper">
                                        <select name="user_id" class="form-control" required style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa; appearance: none;">
                                            <option value="">-- Pilih User --</option>
                                            <?php foreach($users as $u): ?>
                                                <option value="<?= $u['id'] ?>"><?= esc($u['nama']) ?> (<?= esc($u['username']) ?>)</option>
                                            <?php endforeach; ?>
                                        </select>
                                        <i class="fas fa-user input-icon"></i>
                                        <!-- Custom Arrow -->
                                        <i class="fas fa-chevron-down" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #aaa; pointer-events: none;"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- Tanggal Pinjam -->
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Tanggal Pinjam</label>
                                    <div class="input-group-wrapper">
                                        <input type="date" name="tanggal_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required
                                               style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;">
                                        <i class="fas fa-calendar-alt input-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pilih Buku -->
                        <div class="form-group mb-3">
                            <label style="font-weight: 500; color: #444;">Pilih Buku</label>
                            <div class="input-group-wrapper">
                                <select name="buku_id" class="form-control" required style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa; appearance: none;">
                                    <option value="">-- Pilih Buku --</option>
                                    <?php foreach($buku as $b): ?>
                                        <option value="<?= $b['id'] ?>">
                                            <?= esc($b['judul']) ?> 
                                            <small class="text-muted">(Stok: <?= $b['stok'] ?>)</small>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <i class="fas fa-book input-icon"></i>
                                <!-- Custom Arrow -->
                                <i class="fas fa-chevron-down" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #aaa; pointer-events: none;"></i>
                            </div>
                        </div>

                        <!-- Tombol Pinjam -->
                        <button type="submit" class="btn border-0 shadow-sm text-white w-100" 
                                style="background-color: var(--primary-color); padding: 12px; font-weight: 600; border-radius: 8px;">
                            <i class="fas fa-plus-circle mr-2"></i> Proses Peminjaman
                        </button>
                    </form>
                </div>
            </div>

            <!-- TABEL STATUS PINJAM -->
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-body p-4">
                    <h3 class="card-title m-0 mb-3" style="color: #333; font-size: 1.1rem;">Buku yang Sedang Dipinjam</h3>
                    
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
                                <?php if(!empty($transaksi)): $no=1; ?>
                                    <?php foreach($transaksi as $t): ?>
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
                                                    $status = strtolower($t['status']);
                                                    if($status == 'dipinjam') {
                                                        // Badge Merah untuk Dipinjam
                                                        echo '<span style="background-color: #f8d7da; color: #8a1c1c; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;"><i class="fas fa-clock mr-1"></i> Dipinjam</span>';
                                                    } else {
                                                        // Badge Hijau untuk Dikembalikan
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
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <p class="mb-0">Belum ada transaksi</p>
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

<!-- CSS Tambahan untuk Input Style (Termasuk Select Custom) -->
<style>
    .input-group-wrapper {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
        transition: 0.3s;
        pointer-events: none;
    }
    /* Efek Fokus */
    .form-control:focus + .input-icon,
    .input-group-wrapper:focus-within .input-icon {
        color: var(--primary-color);
    }
    .form-control:focus {
        border-color: var(--primary-color) !important;
        background-color: #fff !important;
        box-shadow: 0 0 0 3px rgba(138, 28, 28, 0.1) !important;
    }
    
    /* Custom Arrow for Select */
    select.form-control {
        -moz-appearance: none;
        -webkit-appearance: none;
        appearance: none;
    }
    .input-group-wrapper:focus-within ~ .fa-chevron-down {
        color: var(--primary-color);
    }
</style>
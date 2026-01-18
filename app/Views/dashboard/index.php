<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul halaman -->
                <div class="col-sm-6">
                    <!-- Judul Merah Tua -->
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Dashboard</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Home</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Dashboard</li>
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

            <!-- Card Sambutan (Welcome) -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-lg" style="background: linear-gradient(135deg, var(--primary-color) 0%, #eba8aeff 100%); color: white;">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="card-title font-weight-bold mb-1">Selamat Datang, <?= esc(session()->get('nama')) ?>!</h3>
                                
                            </div>
                            <div style="font-size: 4rem; opacity: 0.2;">
                                <i class="fas fa-book-reader"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik Cards (Modern Style) -->
            <div class="row">

                <!-- Total User -->
                <div class="col-lg-3 col-6">
                    <div class="card border-0 shadow-sm rounded-lg h-100" style="border-left: 4px solid #3498db;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.75rem; font-weight: 600;">Total User</p>
                                    <h3 class="mb-0 font-weight-bold" style="color: #333;"><?= $totalUser ?? 0 ?></h3>
                                </div>
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #e3f2fd; color: #3498db;">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="<?= base_url('User') ?>" class="text-decoration-none" style="font-size: 0.85rem; color: #3498db; font-weight: 500;">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Kategori -->
                <div class="col-lg-3 col-6">
                    <div class="card border-0 shadow-sm rounded-lg h-100" style="border-left: 4px solid #2ecc71;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.75rem; font-weight: 600;">Total Kategori</p>
                                    <h3 class="mb-0 font-weight-bold" style="color: #333;"><?= $totalKategori ?? 0 ?></h3>
                                </div>
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #e8f8f5; color: #2ecc71;">
                                    <i class="fas fa-layer-group"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="<?= base_url('Kategori') ?>" class="text-decoration-none" style="font-size: 0.85rem; color: #2ecc71; font-weight: 500;">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Buku -->
                <div class="col-lg-3 col-6">
                    <div class="card border-0 shadow-sm rounded-lg h-100" style="border-left: 4px solid #8a1c1c;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.75rem; font-weight: 600;">Total Buku</p>
                                    <h3 class="mb-0 font-weight-bold" style="color: #333;"><?= $totalBuku ?? 0 ?></h3>
                                </div>
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #f8d7da; color: #8a1c1c;">
                                    <i class="fas fa-book"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="<?= base_url('Buku') ?>" class="text-decoration-none" style="font-size: 0.85rem; color: #8a1c1c; font-weight: 500;">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transaksi Aktif -->
                <div class="col-lg-3 col-6">
                    <div class="card border-0 shadow-sm rounded-lg h-100" style="border-left: 4px solid #f39c12;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1 text-uppercase" style="font-size: 0.75rem; font-weight: 600;">Dipinjam</p>
                                    <h3 class="mb-0 font-weight-bold" style="color: #333;"><?= $totalPinjam ?? 0 ?></h3>
                                </div>
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: #fef5e7; color: #f39c12;">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="<?= base_url('Transaksi/PinjamBuku') ?>" class="text-decoration-none" style="font-size: 0.85rem; color: #f39c12; font-weight: 500;">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
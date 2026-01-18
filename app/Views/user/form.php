<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Tambah User</h1>
                </div>

                <!-- Breadcrumb / penunjuk lokasi -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('User') ?>" style="color: #555;">User</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Tambah</li>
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
            <div class="row justify-content-center"> <!-- Center kolom agar tampil rapi -->

                <!-- Form diletakkan di tengah -->
                <div class="col-lg-8">

                    <!-- Card Modern -->
                    <div class="card border-0 shadow-sm rounded-lg">
                        <div class="card-body p-5">

                            <!-- Header Card -->
                            <div class="text-center mb-4">
                                <div class="icon-box mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px; background-color: #f8d7da; color: var(--primary-color);">
                                    <i class="fas fa-user-plus fa-lg"></i>
                                </div>
                                <h3 class="card-title m-0">Form User Baru</h3>
                                <p class="text-muted small">Silakan lengkapi data pengguna di bawah ini</p>
                            </div>

                            <!-- =====================
                                 FORM TAMBAH USER
                                 ===================== -->
                            <form method="post" action="<?= base_url('User/proses') ?>">

                                <!-- Input Nama Lengkap -->
                                <div class="form-group mb-4">
                                    <label style="font-weight: 500; color: #444;">Nama Lengkap</label>
                                    <div class="input-group-wrapper">
                                        <input type="text"
                                               name="nama"
                                               class="form-control"
                                               style="padding-left: 45px; height: 50px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                               placeholder="Masukkan nama lengkap"
                                               required>
                                        <i class="fas fa-user input-icon"></i>
                                    </div>
                                </div>

                                <!-- Input Username -->
                                <div class="form-group mb-4">
                                    <label style="font-weight: 500; color: #444;">Username</label>
                                    <div class="input-group-wrapper">
                                        <input type="text"
                                               name="username"
                                               class="form-control"
                                               style="padding-left: 45px; height: 50px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                               placeholder="Buat username unik"
                                               required>
                                        <i class="fas fa-at input-icon"></i>
                                    </div>
                                </div>

                                <!-- Input Password -->
                                <div class="form-group mb-4">
                                    <label style="font-weight: 500; color: #444;">Password</label>
                                    <div class="input-group-wrapper">
                                        <input type="password"
                                               name="pass"
                                               class="form-control"
                                               style="padding-left: 45px; height: 50px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                               placeholder="Masukkan password"
                                               required>
                                        <i class="fas fa-lock input-icon"></i>
                                    </div>
                                </div>

                                <!-- Tombol aksi -->
                                <div class="d-flex justify-content-between mt-5">
                                    <!-- Kembali ke daftar user -->
                                    <a href="<?= base_url('User') ?>" class="btn border-0 shadow-sm" 
                                       style="background-color: #e9ecef; color: #555; padding: 12px 30px; font-weight: 600; border-radius: 8px;">
                                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                                    </a>
                                    <!-- Tombol simpan data -->
                                    <button type="submit" class="btn border-0 shadow-sm" 
                                            style="background-color: var(--primary-color); color: white; padding: 12px 30px; font-weight: 600; border-radius: 8px;">
                                        <i class="fas fa-save mr-2"></i> Simpan Data
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSS Tambahan Khusus untuk Input Style ini (Agar ikon berada di dalam) -->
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
    }
    .form-control:focus + .input-icon,
    .input-group-wrapper:focus-within .input-icon {
        color: var(--primary-color);
    }
    .form-control:focus {
        border-color: var(--primary-color) !important;
        background-color: #fff !important;
        box-shadow: 0 0 0 3px rgba(138, 28, 28, 0.1) !important;
    }
</style>
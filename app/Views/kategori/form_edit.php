<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Edit Kategori</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('Kategori') ?>" style="color: #555;">Kategori</a></li>
                        <li class="breadcrumb-item active" style="color: var(--primary-color); font-weight: 600;">Edit</li>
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
            
            <!-- Form di posisi KIRI (menggunakan col-lg-6) -->
            <div class="row">
                <div class="col-lg-6">

                    <!-- Card Modern -->
                    <div class="card border-0 shadow-sm rounded-lg">
                        <div class="card-body p-4">

                            <!-- Header Card -->
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mr-3" 
                                     style="width: 50px; height: 50px; background-color: #f8d7da; color: var(--primary-color);">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div>
                                    <h3 class="card-title m-0" style="color: #333; font-size: 1.1rem;">Edit Kategori</h3>
                                    <small class="text-muted">Ubah nama kategori buku</small>
                                </div>
                            </div>

                            <!-- =====================
                                 FORM EDIT KATEGORI
                                 ===================== -->
                            <form method="post" action="<?= base_url('Kategori/update/'.$kategori['id']) ?>">

                                <!-- Input Nama Kategori -->
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Nama Kategori</label>
                                    <div class="input-group-wrapper">
                                        <input type="text" 
                                               name="nama_kategori" 
                                               class="form-control" 
                                               style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                               value="<?= esc($kategori['nama_kategori']) ?>" 
                                               required>
                                        <i class="fas fa-tag input-icon"></i>
                                    </div>
                                </div>

                                <!-- Tombol aksi -->
                                <div class="d-flex justify-content-between mt-4">
                                    <!-- Kembali -->
                                    <a href="<?= base_url('Kategori') ?>" class="btn border-0 shadow-sm" 
                                       style="background-color: #e9ecef; color: #555; padding: 10px 25px; font-weight: 600; border-radius: 8px;">
                                        <i class="fas fa-arrow-left mr-2"></i> Batal
                                    </a>
                                    <!-- Update -->
                                    <button type="submit" class="btn border-0 shadow-sm" 
                                            style="background-color: var(--primary-color); color: white; padding: 10px 25px; font-weight: 600; border-radius: 8px;">
                                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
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

<!-- CSS Tambahan untuk Input Style -->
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
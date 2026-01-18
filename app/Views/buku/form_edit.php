<div class="content-wrapper">
    <!-- =====================
         HEADER HALAMAN
         ===================== -->
    <div class="content-header" style="background: transparent; border-bottom: none;">
        <div class="container-fluid">
            <div class="row mb-3">
                <!-- Judul halaman -->
                <div class="col-sm-6">
                    <h1 class="m-0" style="font-weight: 700; color: var(--primary-color);">Edit Buku</h1>
                </div>
                <!-- Breadcrumb -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right bg-white shadow-sm" style="border-radius: 8px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="<?= base_url('Dashboard') ?>" style="color: #555;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('Buku') ?>" style="color: #555;">Buku</a></li>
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
            
            <!-- Form di posisi KIRI -->
            <div class="row">
                <div class="col-lg-8">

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
                                    <h3 class="card-title m-0" style="color: #333; font-size: 1.1rem;">Edit Data Buku</h3>
                                    <small class="text-muted">Perbarui informasi dan gambar buku</small>
                                </div>
                            </div>

                            <!-- =====================
                                 FORM EDIT BUKU
                                 ===================== -->
                            <!-- ⚠️ multipart WAJIB -->
                            <form method="post"
                                  action="<?= base_url('Buku/update/' . $buku['id']) ?>"
                                  enctype="multipart/form-data">

                                <!-- Input Judul -->
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Judul Buku</label>
                                    <div class="input-group-wrapper">
                                        <input type="text" 
                                               name="judul"
                                               class="form-control" 
                                               style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                               value="<?= esc($buku['judul']) ?>" required>
                                        <i class="fas fa-heading input-icon"></i>
                                    </div>
                                </div>

                                <!-- PREVIEW GAMBAR LAMA -->
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Gambar Saat Ini</label>
                                    <div class="d-flex align-items-start p-3" style="border: 1px dashed #ccc; border-radius: 8px; background: #fdfdfd;">
                                        <?php if (!empty($buku['gambar'])): ?>
                                            <img src="<?= base_url('uploads/buku/' . $buku['gambar']) ?>"
                                                 class="rounded shadow-sm mr-3"
                                                 style="width: 80px; height: 110px; object-fit: cover; border: 1px solid #eee;">
                                            <div>
                                                <small class="d-block text-muted">File saat ini:</small>
                                                <span class="text-dark font-weight-bold text-truncate d-block" style="max-width: 200px;"><?= esc($buku['gambar']) ?></span>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center w-100 py-2">
                                                <i class="fas fa-image fa-2x text-muted"></i>
                                                <p class="mb-0 text-muted small">Tidak ada gambar</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Upload Gambar Baru -->
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Ganti Gambar (Opsional)</label>
                                    <div class="input-group-wrapper">
                                        <input type="file" 
                                               name="gambar"
                                               class="form-control" 
                                               style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                               accept="image/*">
                                        <i class="fas fa-camera input-icon"></i>
                                    </div>
                                    <small class="text-muted" style="margin-left: 5px;">Biarkan kosong jika tidak ingin mengubah gambar</small>
                                </div>

                                <!-- Input Penulis -->
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Penulis</label>
                                    <div class="input-group-wrapper">
                                        <input type="text" 
                                               name="penulis"
                                               class="form-control" 
                                               style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                               value="<?= esc($buku['penulis']) ?>" required>
                                        <i class="fas fa-user-edit input-icon"></i>
                                    </div>
                                </div>

                                <!-- Select Kategori -->
                                <div class="form-group mb-3">
                                    <label style="font-weight: 500; color: #444;">Kategori</label>
                                    <div class="input-group-wrapper">
                                        <select name="kategori_id"
                                                class="form-control" 
                                                style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                                required>
                                            <option value="">-- Pilih Kategori --</option>
                                            <?php foreach ($kategori as $k): ?>
                                                <option value="<?= $k['id'] ?>"
                                                    <?= $k['id'] == $buku['kategori_id'] ? 'selected' : '' ?>>
                                                    <?= esc($k['nama_kategori']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <i class="fas fa-layer-group input-icon"></i>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Input Tahun -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label style="font-weight: 500; color: #444;">Tahun Terbit</label>
                                            <div class="input-group-wrapper">
                                                <input type="number" 
                                                       name="tahun"
                                                       class="form-control" 
                                                       style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                                       value="<?= esc($buku['tahun']) ?>" required>
                                                <i class="fas fa-calendar-alt input-icon"></i>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Input Stok -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label style="font-weight: 500; color: #444;">Stok Buku</label>
                                            <div class="input-group-wrapper">
                                                <input type="number" 
                                                       name="stok"
                                                       class="form-control" 
                                                       style="padding-left: 45px; height: 48px; border-radius: 8px; border: 1px solid #ddd; background: #fafafa;"
                                                       value="<?= esc($buku['stok']) ?>" required>
                                                <i class="fas fa-boxes input-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol aksi -->
                                <div class="d-flex justify-content-between mt-4">
                                    <!-- Kembali -->
                                    <a href="<?= base_url('Buku') ?>" class="btn border-0 shadow-sm" 
                                       style="background-color: #e9ecef; color: #555; padding: 10px 25px; font-weight: 600; border-radius: 8px;">
                                        <i class="fas fa-arrow-left mr-2"></i> Batal
                                    </a>
                                    <!-- Update -->
                                    <button type="submit" class="btn border-0 shadow-sm" 
                                            style="background-color: var(--primary-color); color: white; padding: 10px 25px; font-weight: 600; border-radius: 8px;">
                                        <i class="fas fa-save mr-2"></i> Update Data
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
        pointer-events: none; /* Agar klik tembus ke input */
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
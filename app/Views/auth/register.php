<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Perpustakaan Digital</title>

    <!-- FONT GOOGLE POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/register.css') ?>">


</head>

<body>

<div class="auth-container">

    <!-- HEADER & LOGO FONT ICON -->
    <div class="auth-header">
        <a href="<?= base_url('Auth/login') ?>" class="brand-link">
            <!-- Menggunakan Font Icon (Buku) -->
            <div class="brand-logo-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <!-- Teks Brand -->
            <span class="brand-text">PERPUSTAKAAN</span>
        </a>
        <h4 class="page-title">Buat Akun Baru</h4>
    </div>

    <!-- FORM REGISTER -->
    <div class="auth-body">
        <form method="post" action="<?= base_url('Auth/register') ?>">
            
            <!-- NAMA LENGKAP -->
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-group-wrapper">
                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Contoh: Budi Santoso"
                           required autofocus>
                    <i class="fas fa-id-card input-icon"></i>
                </div>
            </div>

            <!-- USERNAME -->
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-group-wrapper">
                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Buat username unik"
                           required>
                    <i class="fas fa-user input-icon"></i>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group-wrapper">
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimal 5 karakter"
                           required>
                    <i class="fas fa-lock input-icon"></i>
                </div>
            </div>

            <!-- BUTTON DAFTAR -->
            <div class="row">
                <div class="col-12">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-user-plus" style="margin-right: 8px;"></i> DAFTAR SEKARANG
                    </button>
                </div>
            </div>

        </form>

        <!-- LINK LOGIN -->
        <div class="auth-footer">
            Sudah punya akun?
            <a href="<?= base_url('Auth/login') ?>">Login di sini</a>
        </div>

        <!-- FOOTER -->
        <p class="copyright">
            &copy; <?= date('Y') ?> Perpustakaan Digital
        </p>

    </div>

</div>

<!-- JS JQUERY & BOOTSTRAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="script_register.js"></script> <!-- Interaksi tambahan Anda -->

<!-- ALERT SUCCESS DARI SESSION -->
<?php if (session()->getFlashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= session()->getFlashdata('success') ?>',
    confirmButtonColor: '#8a1c1c' // Ubah ke Merah Tua
});
</script>
<?php endif; ?>

<!-- ALERT ERROR DARI SESSION -->
<?php if (session()->getFlashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '<?= session()->getFlashdata('error') ?>',
    confirmButtonColor: '#8a1c1c' // Ubah ke Merah Tua
});
</script>
<?php endif; ?>

</body>
</html>
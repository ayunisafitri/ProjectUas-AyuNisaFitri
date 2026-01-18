<!-- =====================
     FOOTER
     ===================== -->
<footer class="main-footer text-center" style="background: #fff; border-top: 1px solid #eee;">
  <!-- Menggunakan CDN Font Awesome untuk ikon copy -->
  <div style="margin-bottom: 5px;">
      <i class="fab fa-github" style="color: #8a1c1c; margin: 0 5px;"></i>
      <i class="fab fa-facebook" style="color: #8a1c1c; margin: 0 5px;"></i>
      <i class="fab fa-instagram" style="color: #8a1c1c; margin: 0 5px;"></i>
  </div>
  <!-- Menampilkan tahun otomatis + nama aplikasi -->
  <strong style="color: #8a1c1c;">© <?= date('Y') ?> APP PERPUSTAKAAN</strong>
</footer>

</div> <!-- Penutup wrapper utama AdminLTE -->

<!-- =====================
     JAVASCRIPT LIBRARY
     ===================== -->

<!-- jQuery (Gunakan CDN agar stabil) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Bootstrap JS (Gunakan CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AdminLTE JS (Gunakan CDN) -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- =====================
     SWEETALERT2
     ===================== -->

<!-- Library SweetAlert dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/*
|--------------------------------------------------------------------------
| KONFIGURASI TOAST SWEETALERT
|--------------------------------------------------------------------------
| Toast = notifikasi kecil di pojok layar
| Digunakan untuk pesan sukses & error
*/
const Toast = Swal.mixin({
  toast: true,                 // Mode toast (kecil)
  position: 'top-end',         // Posisi kanan atas
  showConfirmButton: false,    // Tidak ada tombol OK
  timer: 3000,                 // Hilang otomatis 3 detik
  background: '#fff',          // Background putih bersih
  iconColor: '#8a1c1c'         /* Ikon berwarna Merah Tua */
});
</script>

<!-- =====================
     FLASHDATA SUCCESS
     ===================== -->
<?php if (session()->getFlashdata('success')): ?>
<script>
/*
| Jika ada flashdata 'success'
| Maka tampilkan notifikasi sukses
*/
Toast.fire({
  icon: 'success',
  title: '<?= session()->getFlashdata('success') ?>'
});
</script>
<?php endif; ?>

<!-- =====================
     FLASHDATA ERROR
     ===================== -->
<?php if (session()->getFlashdata('error')): ?>
<script>
/*
| Jika ada flashdata 'error'
| Maka tampilkan notifikasi error
*/
Toast.fire({
  icon: 'error',
  title: '<?= session()->getFlashdata('error') ?>'
});
</script>
<?php endif; ?>

</body>
</html>
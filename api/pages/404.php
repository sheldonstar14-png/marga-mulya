<?php
$judul = 'Halaman tidak ditemukan - ' . setting('nama_desa');
$menu  = '';
require __DIR__ . '/../inc/header.php';
?>
<div class="wrap page-title sec">
  <h1>Halaman tidak ditemukan</h1>
  <p>Alamat <b>/<?= e($path) ?></b> tidak ada. Mungkin penulisannya keliru atau halamannya sudah dipindah. Pilih tujuan di bawah, atau kembali ke <a href="/">Beranda</a>.</p>
  <nav class="hilang-akses" aria-label="Tujuan yang sering dicari">
    <a href="/">Beranda</a>
    <a href="/data-desa?grup=Layanan+surat#surat">Ajukan surat</a>
    <a href="/data-desa">Informasi desa</a>
    <a href="/wisata">Wisata dan budaya</a>
    <a href="/umkm">Produk UMKM</a>
    <a href="/kontak#darurat">Nomor darurat</a>
  </nav>
</div>
<?php require __DIR__ . '/../inc/footer.php'; ?>

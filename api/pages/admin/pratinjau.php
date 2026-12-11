<?php
// =========================================================
// 13: PRATINJAU sebelum disimpan (berita, wisata, UMKM)
// Tombol "Pratinjau" di form CMS mengirim isian ke sini dan membuka tab baru.
// Tidak ada yang disimpan ke database.
// =========================================================
$modul = $parts[2] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($modul, ['berita', 'wisata', 'umkm'], true)) redirect('/admin/dashboard');
cek_csrf();
$d = array_map(fn($v) => is_string($v) ? trim($v) : '', $_POST);
$foto = preg_match('#^(https://|/assets/|/foto)#', $d['foto'] ?? '') ? $d['foto'] : '';
$angka = fn($k) => (int) preg_replace('/\D/', '', (string) ($d[$k] ?? '0'));

$judul = 'Pratinjau - ' . setting('nama_desa');
$menu = $modul === 'berita' ? 'agenda' : $modul;
require __DIR__ . '/../../inc/header.php';
?>
<div class="pita-pratinjau" role="status"><div class="wrap"><b>Pratinjau</b> Begini tampilannya di website. Belum tersimpan: tutup tab ini lalu tekan <b>Simpan</b> di CMS.</div></div>
<div class="wrap sec">
<?php if ($modul === 'berita'): $blok = blok_kaya((string) ($d['isi'] ?? '')); ?>
  <article class="card berita-kartu" style="max-width:760px">
    <?php if ($foto): ?><figure class="art berita-foto" style="margin:0;position:relative"><img src="<?= e($foto) ?>" alt=""><?= tanda_foto($foto) ?></figure><?php endif; ?>
    <div class="card-body">
      <p class="berita-meta"><?php if (!empty($d['kategori'])): ?><b class="berita-kat"><?= e($d['kategori']) ?></b><?php endif; ?><span><?= !empty($d['tanggal']) ? tgl($d['tanggal']) : '' ?></span></p>
      <h3 class="berita-judul"><?= e($d['judul'] ?? '(Belum ada judul)') ?></h3>
      <?php foreach ($blok as $b): ?><?= $b ?><?php endforeach; ?>
    </div>
  </article>
<?php elseif ($modul === 'umkm'): ?>
  <div class="du-grid">
    <div class="du-foto"><div class="du-foto-utama"><img src="<?= e($foto ?: '/assets/img/ikan.svg') ?>" alt=""><?= $foto ? tanda_foto($foto) : '' ?></div></div>
    <div class="du-isi">
      <span class="tag"><?= e($d['kategori'] ?? '') ?></span>
      <h1><?= e($d['produk'] ?? '(Belum ada nama produk)') ?></h1>
      <p class="du-usaha"><?= e(pisah_ilustrasi($d['nama_usaha'] ?? '')[0]) ?></p>
      <p class="du-harga"><?= rupiah($angka('harga')) ?> <span>/ <?= e($d['satuan'] ?? '') ?></span></p>
      <span class="btn btn-wa btn-penuh" aria-disabled="true">Pesan melalui WhatsApp</span>
      <dl class="du-info"><div><dt>Pemilik</dt><dd><?= e(pisah_ilustrasi($d['pemilik'] ?? '')[0]) ?></dd></div></dl>
      <?php foreach (paragraf_teks((string) ($d['deskripsi'] ?? '')) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
    </div>
  </div>
<?php else: ?>
  <div class="split">
    <div>
      <?php if ($foto): ?><div class="du-foto-utama"><img src="<?= e($foto) ?>" alt=""><?= tanda_foto($foto) ?></div><?php endif; ?>
    </div>
    <div>
      <span class="chip-kecil"><?= e($d['jenis'] ?? '') ?></span>
      <h1><?= e(pisah_ilustrasi($d['nama'] ?? '(Belum ada nama)')[0]) ?></h1>
      <p class="lead"><?= e($d['ringkas'] ?? '') ?></p>
      <p><b><?= $angka('harga') ? rupiah($angka('harga')) : 'Gratis' ?></b><?= !empty($d['jam_buka']) ? ', ' . e($d['jam_buka']) : '' ?></p>
      <?php foreach (paragraf_teks((string) ($d['deskripsi'] ?? '')) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>
</div>
<?php require __DIR__ . '/../../inc/footer.php'; ?>

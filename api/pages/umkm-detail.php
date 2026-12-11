<?php
// =========================================================
// 13: HALAMAN DETAIL PRODUK UMKM, contoh alamat: /umkm/3
// Satu template untuk semua produk; isinya dari CMS > UMKM. ($idUmkm diisi oleh router)
// =========================================================
$u = q1('SELECT * FROM umkm WHERE id = ?', [$idUmkm]);
if (!$u) {
    http_response_code(404);
    $path = 'umkm/' . $idUmkm;
    require __DIR__ . '/404.php';
    return;
}
[$usahaU, $ilusU] = pisah_ilustrasi($u['nama_usaha']);
[$pemilikU] = pisah_ilustrasi($u['pemilik']);
$fotoSemua = array_values(array_filter(array_merge([(string) $u['foto']], explode(',', (string) ($u['foto_lain'] ?? '')))));
$nilai = q1('SELECT COUNT(*) AS n, AVG(bintang) AS rata FROM ulasan_umkm WHERE umkm_id = ? AND tampil = 1', [$u['id']]);
$ulasan = q('SELECT nama, bintang, komentar FROM ulasan_umkm WHERE umkm_id = ? AND tampil = 1 ORDER BY id DESC LIMIT 6', [$u['id']]);
$lain = q('SELECT id, produk, nama_usaha, harga, satuan, foto FROM umkm WHERE id <> ? AND kategori = ? ORDER BY id LIMIT 4', [$u['id'], $u['kategori']]);
if (count($lain) < 2) $lain = q('SELECT id, produk, nama_usaha, harga, satuan, foto FROM umkm WHERE id <> ? ORDER BY id LIMIT 4', [$u['id']]);
$pesan = 'Halo ' . $usahaU . ', saya lihat di website ' . setting('nama_desa') . '. Saya ingin pesan ' . $u['produk'] . ' (' . rupiah((int) $u['harga']) . ' / ' . $u['satuan'] . '). Apakah masih tersedia?';

$judul = $u['produk'] . ' - ' . setting('nama_desa');
$menu  = 'umkm';
require __DIR__ . '/../inc/header.php';
?>
<div class="wrap sec detail-umkm">
  <nav class="remah" aria-label="Lokasi halaman"><a href="/umkm">Produk UMKM</a> <span aria-hidden="true">/</span> <a href="/umkm?kategori=<?= urlencode($u['kategori']) ?>"><?= e($u['kategori']) ?></a></nav>
  <div class="du-grid">
    <div class="du-foto">
      <div class="du-foto-utama"><img id="duFoto" src="<?= e($fotoSemua[0] ?? '/assets/img/ikan.svg') ?>" alt="<?= e($u['produk']) ?>"><?= tanda_foto((string) $u['foto'], $ilusU) ?></div>
      <?php if (count($fotoSemua) > 1): ?>
      <div class="foto-lain"><?php foreach ($fotoSemua as $fl): ?><button type="button" data-ganti-foto="<?= e($fl) ?>" data-sasaran="duFoto" aria-label="Lihat foto lain"><img src="<?= e($fl) ?>" alt="" loading="lazy"></button><?php endforeach; ?></div>
      <?php endif; ?>
      <?php if (!empty($u['sumber_foto'])): ?><p class="kredit-bawah">Foto: <?php if (!empty($u['sumber_url'])): ?><a href="<?= e($u['sumber_url']) ?>" target="_blank" rel="noopener"><?= e($u['sumber_foto']) ?></a><?php else: ?><?= e($u['sumber_foto']) ?><?php endif; ?></p><?php endif; ?>
    </div>
    <div class="du-isi">
      <span class="tag"><?= e($u['kategori']) ?></span>
      <h1><?= e($u['produk']) ?></h1>
      <p class="du-usaha"><?= e($usahaU) ?></p>
      <p class="du-harga"><?= rupiah($u['harga']) ?> <span>/ <?= e($u['satuan']) ?></span></p>
      <?php if ((int) ($nilai['n'] ?? 0) > 0): ?><p class="small"><span class="bintang" aria-hidden="true"><?= bintang((int) round($nilai['rata'])) ?></span> <b><?= str_replace('.', ',', (string) round((float) $nilai['rata'], 1)) ?></b> dari <?= (int) $nilai['n'] ?> ulasan</p><?php endif; ?>
      <a class="btn btn-wa btn-penuh" href="<?= e(wa_link($u['wa'], $pesan)) ?>" target="_blank" rel="noopener">Pesan melalui WhatsApp</a>
      <dl class="du-info">
        <div><dt>Pemilik</dt><dd><?= e($pemilikU) ?></dd></div>
        <?php if (!empty($u['izin'])): ?><div><dt>Izin usaha</dt><dd><?= e($u['izin']) ?></dd></div><?php endif; ?>
        <?php if (!empty($u['pengiriman'])): ?><div><dt>Cara menerima</dt><dd><?= e($u['pengiriman']) ?></dd></div><?php endif; ?>
      </dl>
      <?php if (!empty($u['deskripsi'])): ?><h2>Tentang produk</h2><?php foreach (paragraf_teks((string) $u['deskripsi']) as $p): ?><p><?= e($p) ?></p><?php endforeach; ?><?php endif; ?>
    </div>
  </div>

  <?php if ($ulasan): ?>
  <section class="du-ulasan" aria-labelledby="judulUlasan">
    <h2 id="judulUlasan">Ulasan pembeli</h2>
    <div class="du-ulasan-grid">
      <?php foreach ($ulasan as $ul): ?><blockquote class="ulasan-mini"><span class="bintang" aria-label="<?= (int) $ul['bintang'] ?> bintang"><?= bintang((int) $ul['bintang']) ?></span> <?= e($ul['komentar']) ?> <cite><?= e($ul['nama']) ?></cite></blockquote><?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
  <p><a href="/umkm#umkm-<?= (int) $u['id'] ?>">Beri ulasan untuk produk ini</a></p>

  <?php if ($lain): ?>
  <section aria-labelledby="judulLain" style="margin-top:32px">
    <div class="kepala"><h2 id="judulLain">Produk warga lainnya</h2><a href="/umkm">Lihat semua produk</a></div>
    <div class="produk-grid">
      <?php foreach ($lain as $l): [$usL, $ilL] = pisah_ilustrasi($l['nama_usaha']); ?>
        <a class="u-kartu" href="/umkm/<?= (int) $l['id'] ?>">
          <span class="u-foto"><img src="<?= e($l['foto'] ?: '/assets/img/ikan.svg') ?>" alt="" loading="lazy"><?= tanda_foto((string) $l['foto'], $ilL) ?></span>
          <span class="u-isi"><b><?= e($l['produk']) ?></b><span><?= e($usL) ?></span><span><b class="u-harga"><?= rupiah($l['harga']) ?></b> / <?= e($l['satuan']) ?></span></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>
</div>
<?php
$scriptHalaman = '<script>document.querySelectorAll("[data-ganti-foto]").forEach(b=>b.addEventListener("click",()=>{const f=document.getElementById(b.dataset.sasaran||"");if(f)f.src=b.dataset.gantiFoto;}));</script>';
require __DIR__ . '/../inc/footer.php';

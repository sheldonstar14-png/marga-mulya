<?php
// =========================================================
// HALAMAN PROFIL DESA
// =========================================================
$aparat = q('SELECT * FROM aparat ORDER BY urutan, id');
$batas = [
    'Utara'   => setting('batas_utara'),
    'Timur'   => setting('batas_timur'),
    'Selatan' => setting('batas_selatan'),
    'Barat'   => setting('batas_barat'),
];

// ---------- Peta desa berlapis (Fase 12) ----------
// Lima lapisan bisa dinyalakan atau dimatikan: wisata, UMKM, fasilitas, pembangunan, rawan bencana.
$LAPISAN = [
    'wisata'      => ['Wisata', '#F08A5D'],
    'umkm'        => ['UMKM', '#15607F'],
    'fasilitas'   => ['Fasilitas umum', '#1F6F8B'],
    'pembangunan' => ['Pembangunan', '#6B4FA0'],
    'rawan'       => ['Rawan bencana', '#B3261E'],
];
$titikPeta = [];
$daftarPeta = [];
$tambah = function (string $lapis, array $r, string $nama, string $ket, string $url = '', int $radius = 0) use (&$titikPeta, &$daftarPeta, $LAPISAN) {
    if ($r['lat'] === null || $r['lng'] === null) return;
    $t = ['lat' => (float) $r['lat'], 'lng' => (float) $r['lng'], 'nama' => $nama, 'kat' => $lapis, 'warna' => $LAPISAN[$lapis][1], 'ket' => $ket];
    if ($url) $t['url'] = $url;
    if ($radius) $t['radius'] = $radius;
    $titikPeta[] = $t;
    $daftarPeta[$lapis][] = ['nama' => $nama, 'ket' => $ket, 'url' => $url, 'lat' => (float) $r['lat'], 'lng' => (float) $r['lng'], 'warna' => $LAPISAN[$lapis][1], 'zona' => $radius > 0];
};
foreach (q('SELECT slug, nama, jenis, lat, lng FROM wisata WHERE aktif = 1 ORDER BY id') as $r) $tambah('wisata', $r, $r['nama'], $r['jenis'], '/wisata/' . $r['slug']);
foreach (q('SELECT nama_usaha, produk, lat, lng FROM umkm ORDER BY id') as $r) $tambah('umkm', $r, $r['nama_usaha'], $r['produk'], '/umkm');
foreach (q('SELECT nama, kategori, keterangan, lat, lng FROM fasilitas ORDER BY kategori, nama') as $r) $tambah('fasilitas', $r, $r['nama'], trim($r['kategori'] . ($r['keterangan'] ? '. ' . $r['keterangan'] : '')));
foreach (q('SELECT nama, status, progres, lat, lng FROM pembangunan ORDER BY tahun DESC, id DESC') as $r) $tambah('pembangunan', $r, $r['nama'], $r['status'] . ', progres ' . (int) $r['progres'] . '%', '/data-desa?grup=Pembangunan');
foreach (q('SELECT nama, jenis, keterangan, radius_m, lat, lng FROM zona_rawan ORDER BY jenis, nama') as $r) $tambah('rawan', $r, $r['nama'], 'Rawan ' . strtolower($r['jenis']) . '. ' . $r['keterangan'], '', (int) $r['radius_m']);
$pakaiCuaca = !empty($daftarPeta['rawan']); // siaga cuaca menyorot zona rawan

$judul = 'Profil - ' . setting('nama_desa');
$menu  = 'profil';
require __DIR__ . '/../inc/header.php';
?>
<div class="wrap page-title">
  <h1>Profil desa</h1>
  <?php // 13: ringkas dulu (dua kalimat), sisanya bisa dibuka
  $kalimatProfil = preg_split('/(?<=[.!?])\s+(?=[A-Z0-9])/u', trim(setting('profil_ringkas')));
  $ringkasProfil = implode(' ', array_slice($kalimatProfil, 0, 2)); $sisaProfil = implode(' ', array_slice($kalimatProfil, 2)); ?>
  <p><?= e($ringkasProfil) ?></p>
  <?php if ($sisaProfil !== ''): ?><details class="baca-lagi baca-terang"><summary>Baca selengkapnya</summary><p><?= e($sisaProfil) ?></p></details><?php endif; ?>
</div>


<nav class="subnav-lekat" aria-label="Bagian halaman profil"><div class="wrap">
  <a href="#sambutan">Sambutan</a><a href="#visi">Visi dan misi</a><a href="#perangkat">Perangkat desa</a><?php if (lembaga_desa()): ?><a href="#lembaga">Lembaga</a><?php endif; ?><a href="#peta-desa">Peta desa</a>
</div></nav>

<div class="wrap sec" style="padding-top:28px">
  <?= sambutan_html(false) ?>
</div>

<div class="wrap sec profil-grid" style="padding-top:0">
  <div class="panel" id="visi">
    <?php [$visi, $ilusVisi] = pisah_ilustrasi(setting('visi'));
      $misiList = array_map(fn($m) => pisah_ilustrasi($m), per_baris(setting('misi')));
      $ilusMisi = $ilusVisi || array_filter(array_column($misiList, 1)); ?>
    <div class="head-row" style="margin-bottom:6px"><h2 style="margin:0;font-size:1.5rem">Visi dan misi</h2><?= tanda_ilustrasi((bool) $ilusMisi, 'Ilustrasi, menunggu dokumen RPJMDes') ?></div>
    <p class="visi-teks">&ldquo;<?= e($visi) ?>&rdquo;</p>
    <h3>Misi</h3>
    <ol class="misi-daftar">
      <?php foreach ($misiList as [$misi]): ?><li><?= e($misi) ?></li><?php endforeach; ?>
    </ol>
  </div>
  <div class="panel" id="wilayah">
    <h2 style="font-size:1.5rem">Batas wilayah</h2>
    <div class="table-wrap">
      <table>
        <tr><th>Arah</th><th>Berbatasan dengan</th></tr>
        <?php foreach ($batas as $arah => $nama): ?>
          <tr><td><?= $arah ?></td><td><?= e($nama) ?></td></tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="panel">
    <h3>Penggunaan lahan</h3>
    <div class="bars"><?= bar_list(statistik('Lahan')) ?></div>
    <?= tautan_referensi() ?>
  </div>

  <div class="panel">
    <h3>Pemerintahan dan keamanan</h3>
    <div class="bars"><?= bar_list(statistik('Pemerintahan')) ?></div>
    <p class="small" style="margin:10px 0 0"><a href="/data-desa?grup=Pemerintahan">Data aparat desa dan kecamatan lengkap</a></p>
  </div>
</div>

<section class="wrap sec" id="perangkat" aria-labelledby="judul-perangkat" style="padding-top:0">
  <h2 id="judul-perangkat">Perangkat desa</h2>
  <div class="perangkat-grid">
    <?php foreach ($aparat as $a): [$namaA] = pisah_ilustrasi((string) $a['nama']);
      $inisial = mb_strtoupper(implode('', array_map(fn($k) => mb_substr($k, 0, 1), array_slice(preg_split('/\s+/', trim(preg_replace('/\(.*?\)/', '', $namaA))), 0, 2))));
      $namaAlt = trim(preg_replace('/\s*\(.*?\)\s*/', ' ', $namaA)); ?>
      <article class="perangkat-kartu">
        <?php if (!empty($a['foto'])): ?><img src="<?= e($a['foto']) ?>" alt="Foto <?= e($namaAlt) ?>" loading="lazy"><?= tanda_foto((string) $a['foto']) ?><?php else: ?><span class="perangkat-inisial" aria-hidden="true"><?= e($inisial) ?></span><?php endif; ?>
        <?php $namaBersih = trim(preg_replace('/\s*\((nama )?ilustrasi\)\s*/i', ' ', (string) $a['nama'])); $namaIlus = $namaBersih !== trim((string) $a['nama']); ?>
        <b><?= e($namaBersih) ?></b><span><?= e($a['jabatan']) ?></span><?= tanda_ilustrasi($namaIlus, 'Nama ilustrasi') ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<?php $lembaga = lembaga_desa(); if ($lembaga): ?>
<section class="sec sec-putih" id="lembaga" aria-labelledby="judul-lembaga"><div class="wrap">
  <div class="kepala"><div><h2 id="judul-lembaga">Lembaga desa dan kegiatan rutin</h2><p>Kelompok warga yang menggerakkan kegiatan desa sehari-hari.</p></div></div>
  <?php // 13e: dikelompokkan per jenis; tekan kelompok untuk melihat detail tiap lembaga
  $grupLembaga = []; foreach ($lembaga as $l) $grupLembaga[$l['jenis'] ?: 'Lainnya'][] = $l; ?>
  <div class="lembaga-grup-grid">
    <?php foreach ($grupLembaga as $jenisL => $anggotaL): ?>
      <details class="lembaga-grup">
        <summary>
          <span class="lg-judul"><b><?= e($jenisL) ?></b><small><?= count($anggotaL) ?> lembaga</small></span>
          <span class="lg-nama"><?= e(implode(', ', array_map(fn($x) => $x['nama'], $anggotaL))) ?></span>
          <svg class="lg-panah" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
        </summary>
        <div class="lg-isi">
          <?php foreach ($anggotaL as $l): ?>
            <article class="lg-item">
              <h3><?= e($l['nama']) ?> <?= tanda_ilustrasi((bool) $l['ilustrasi']) ?></h3>
              <p><?= e($l['kegiatan']) ?></p>
              <dl><div><dt>Jadwal</dt><dd><?= e($l['jadwal']) ?></dd></div><?php if ((int) $l['anggota']): ?><div><dt>Anggota</dt><dd><?= angka($l['anggota']) ?> orang</dd></div><?php endif; ?></dl>
            </article>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>
<?php if ($titikPeta): ?>
<div class="sec tint" id="peta-desa"><div class="wrap">
  <h2 id="fasilitas">Peta desa</h2>
  <p class="muted" style="max-width:70ch">Tekan nama tempat untuk melihatnya di Google Maps, atau tekan Rute untuk petunjuk arah. Zona rawan banjir, rob, atau abrasi ditandai merah dan disorot saat ada siaga cuaca.</p>
  <div class="siaga" data-siaga data-lat="<?= e(setting('lat')) ?>" data-lng="<?= e(setting('lng')) ?>" hidden></div>
  <?php $grupPeta = []; foreach ($LAPISAN as $k => [$label]) if (!empty($daftarPeta[$k])) $grupPeta[$label] = $daftarPeta[$k]; ?>
  <?= peta_google('peta-desa-isi', $grupPeta, 'Peta Google ' . setting('nama_desa')) ?>
</div></div>
<?php endif; ?>
<?php if (aktif('profil_prinsip')): ?>
<section class="sec" aria-labelledby="judul-prinsip"><div class="wrap">
  <div class="sec-head"><h2 id="judul-prinsip">Prinsip website desa ini</h2><p>Dibuat agar teknologi membantu semua warga, bukan hanya yang sudah terbiasa dengan internet.</p></div>
  <div class="prinsip-grid">
    <article class="prinsip">
      <h3>Inovatif, tetap sederhana</h3>
      <p>Surat online, asisten desa bermenu yang jawabannya disusun petugas, dan peta yang menyorot zona rob saat siaga cuaca. Semua nyaman dibuka dari ponsel.</p>
      <a href="/data-desa?grup=Layanan+surat">Ajukan surat secara online</a>
    </article>
    <article class="prinsip">
      <h3>Tumbuh bersama</h3>
      <p><?= e(teks('profil_ajakan')) ?></p>
      <a href="/agenda">Ikut gotong royong</a>
    </article>
    <article class="prinsip">
      <h3>Peduli pada yang paling membutuhkan</h3>
      <p>Huruf besar dan kontras tinggi untuk lansia, bahasa sehari-hari, aspirasi boleh tanpa nama, dan nama penerima bansos selalu disamarkan. Website ini tidak pernah meminta KTP, KK, atau NIK.</p>
      <a href="/kontak#privasi">Baca kebijakan privasi</a>
    </article>
  </div>
  <div class="sdg-ringkas" id="sdgs">
    <p><b>Mendukung Tujuan Pembangunan Berkelanjutan (SDGs):</b></p>
    <ul>
      <?php foreach ([1 => 'bantuan sosial yang terbuka', 8 => 'UMKM warga tanpa perantara', 11 => 'peta zona rawan rob dan banjir', 14 => 'mangrove dan pesisir yang lestari', 16 => 'aspirasi dan anggaran yang transparan'] as $n => $ket): ?>
        <li><?= sdg_bulat($n) ?><span><?= e(SDG[$n][0]) ?>: <?= e($ket) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div></section>
<?php endif; ?>
<?php require __DIR__ . '/../inc/footer.php'; ?>

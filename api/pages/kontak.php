<?php
// =========================================================
// HALAMAN KONTAK
//   - Nomor darurat (bisa langsung ditelepon dari HP)
//   - (12s) Form "Kirim pesan" dan "Permintaan data pribadi" dihapus: pertanyaan memakai
//     aspirasi kategori Pertanyaan umum, hak data pribadi lewat WhatsApp atau email desa.
//   - (12z) Aspirasi dipindah ke /data-desa?grup=Aspirasi (aspirasi-logika.php + bagian-aspirasi.php)
// =========================================================
$hariSimpan = max(30, (int) setting('simpan_data_hari'));
$darurat = q('SELECT nama, nomor, keterangan FROM darurat ORDER BY urutan, id');

$titik = [['lat' => (float) setting('lat'), 'lng' => (float) setting('lng'), 'nama' => 'Kantor ' . setting('nama_desa'), 'jenis' => 'pilih']];

$judul = 'Kontak - ' . setting('nama_desa');
$menu  = 'kontak';
require __DIR__ . '/../inc/header.php';
?>
<div class="wrap page-title">
  <h1>Kontak desa</h1>
  <p><?= e(teks('intro_kontak')) ?></p>
</div>

<?php if ($darurat): ?>
<section class="wrap darurat-a" id="darurat" aria-labelledby="judul-darurat">
  <div class="darurat-kepala">
    <h2 id="judul-darurat">Nomor darurat</h2>
    <p>Tekan kartu untuk langsung menelepon dari HP. Nomor 112 bebas pulsa untuk semua keadaan darurat.</p>
  </div>
  <div class="darurat-kartu">
    <?php foreach ($darurat as $d): ?>
      <a class="darurat-item" href="tel:<?= e(preg_replace('/[^0-9+]/', '', $d['nomor'])) ?>">
        <span class="darurat-nomor"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><?= e($d['nomor']) ?></span>
        <b><?= e($d['nama']) ?></b>
        <small><?= e($d['keterangan'] ?: 'Tekan untuk menelepon') ?></small>
      </a>
    <?php endforeach; ?>
    <a class="darurat-item darurat-desa" href="<?= e(wa_link(setting('wa'), 'Halo petugas ' . setting('nama_desa') . ', saya perlu bantuan segera: ')) ?>" target="_blank" rel="noopener">
      <span class="darurat-nomor"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg>WA desa</span>
      <b>Petugas <?= e(setting('nama_desa')) ?></b>
      <small>Banjir, rob, pohon tumbang, atau warga butuh bantuan. Di luar jam kantor, tetap hubungi 112.</small>
    </a>
  </div>
</section>
<?php endif; ?>

<div class="wrap sec split" style="padding-top:24px" id="peta">
  <div class="panel">
    <h3>Kantor <?= e(setting('nama_desa')) ?></h3>
    <p><?= e(setting('alamat')) ?><br><?= e(setting('kecamatan')) ?>, <?= e(setting('kabupaten')) ?></p>
    <p><b>Jam layanan</b><br><?= e(setting('jam_layanan')) ?></p>
    <p><b>Email</b><br><?= e(setting('email')) ?></p>
    <p><b>WhatsApp</b><br>+<?= e(setting('wa')) ?></p>
    <div class="actions">
      <a class="btn btn-wa" href="<?= e(wa_link(setting('wa'), 'Halo ' . setting('nama_desa') . ', saya ingin bertanya.')) ?>" target="_blank" rel="noopener">Chat WhatsApp desa</a>
      <a class="btn btn-ghost" href="/data-desa?grup=Aspirasi&amp;kategori=Pertanyaan#aspirasi">Tulis pertanyaan</a>
    </div>
  </div>
  <div class="panel">
    <h3>Lokasi kantor desa</h3>
    <?php $koordinat = setting('lat') . ',' . setting('lng'); ?>
    <iframe class="peta-google" title="Peta lokasi kantor <?= e(setting('nama_desa')) ?> di Google Maps" src="https://maps.google.com/maps?q=<?= urlencode($koordinat) ?>&amp;z=15&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    <a class="btn btn-ghost btn-sm" style="margin-top:10px" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= urlencode($koordinat) ?>" target="_blank" rel="noopener">Petunjuk arah di Google Maps</a>
    <p class="hint">Titik peta adalah perkiraan. Petugas bisa menggesernya lewat CMS &gt; Pengaturan.</p>
  </div>
</div>

<div class="sec" id="aspirasi" style="padding-top:0"><div class="wrap">
  <div class="panel aspirasi-pindah">
    <h2 style="margin-top:0">Aspirasi, pertanyaan, dan pengaduan</h2>
    <p class="muted">Kirim aspirasi atau pertanyaan tertulis, lalu pantau perkembangannya dengan kode lacak di Papan Aspirasi.</p>
    <div class="actions"><a class="btn btn-main" href="/data-desa?grup=Aspirasi#aspirasi">Kirim aspirasi atau pertanyaan</a><a class="btn btn-ghost" href="/data-desa?grup=Aspirasi#papan">Lihat Papan Aspirasi</a></div>
  </div>
</div></div>

<div class="sec" id="privasi"><div class="wrap">
  <details class="privasi-lipat">
  <summary><h2>Privasi dan data pribadimu</h2><span class="muted">Website ini tidak meminta KTP, KK, atau NIK. Buka untuk membaca data apa yang disimpan dan hakmu.</span></summary>
  <p class="muted" style="max-width:70ch">Kami mengikuti Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi: data diambil secukupnya, dipakai sesuai tujuan, dan kamu berhak mengaturnya.</p>
  <div class="grid g3 privasi-poin">
    <div class="panel"><h3>Data yang kami simpan</h3><ul class="small">
      <li>Pengajuan surat dan izin: nama, WhatsApp, email (opsional), dan keperluan.</li>
      <li>Aspirasi dan pertanyaan: nama dan kontak (boleh tanpa nama untuk aspirasi), serta foto laporan kalau dilampirkan.</li>
      <li>Relawan gotong royong: nama dan WhatsApp, dihapus 30 hari setelah kegiatan.</li>
      <li>Kami tidak meminta KTP, KK, atau NIK lewat website.</li></ul></div>
    <div class="panel"><h3>Untuk apa dan berapa lama</h3><ul class="small">
      <li>Hanya untuk mengurus surat, menjawab pertanyaan, dan menindaklanjuti aspirasi.</li>
      <li>Tidak dijual dan tidak dibagikan untuk iklan.</li>
      <li>Nama dan kontak dihapus otomatis <?= $hariSimpan ?> hari setelah urusan selesai. Angka statistik tanpa nama tetap disimpan.</li></ul></div>
    <div class="panel"><h3>Hakmu</h3><ul class="small">
      <li>Meminta salinan data pribadimu.</li>
      <li>Meminta data yang salah diperbaiki.</li>
      <li>Meminta data dihapus atau menarik persetujuan.</li>
      <li>Penanggung jawab: <?= e(setting('kontak_privasi')) ?>.</li></ul></div>
  </div>

  <div class="panel hak-data" style="margin-top:20px">
    <h3>Cara memakai hak atas data pribadimu</h3>
    <p>Kirim permintaanmu lewat <a href="<?= e(wa_link(setting('wa'), 'Halo petugas ' . setting('nama_desa') . ', saya ingin mengajukan permintaan data pribadi: (salinan / perbaikan / penghapusan / tarik persetujuan). Kode terkait: ')) ?>" target="_blank" rel="noopener">WhatsApp desa</a><?php if (setting('email') !== ''): ?> atau email <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a><?php endif; ?>. Sebutkan jenis permintaan (salinan, perbaikan, penghapusan, atau tarik persetujuan), nama yang dulu dipakai, dan kode terkait bila ada, misalnya kode surat SRT- atau aspirasi ADU-.</p>
    <p style="margin:0">Petugas mencocokkan data lewat nomor atau email yang sama dengan yang dulu kamu pakai, lalu menindaklanjutinya sesuai UU Pelindungan Data Pribadi dan mengabari hasilnya. Kamu juga bisa datang langsung ke kantor desa di jam layanan.</p>
  </div>
  </details>
</div></div>
<?php
$scriptHalaman = <<<'JS'
<script>
// Kirim tanpa nama: sembunyikan kolom nama
(function () {
  const cek = document.getElementById('a-anonim'), kotak = document.getElementById('a-identitas');
  if (!cek || !kotak) return;
  const atur = () => { kotak.hidden = cek.checked; };
  cek.addEventListener('change', atur); atur();
})();
</script>
JS;
require __DIR__ . '/../inc/footer.php'; ?>

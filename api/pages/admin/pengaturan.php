<?php
// =========================================================
// PROFIL DESA (/admin/profil) dan PENGATURAN UMUM (/admin/pengaturan)
// Keduanya mengubah tabel pengaturan (kunci -> nilai).
// =========================================================
$grup = [
    'profil' => [
        'judul' => 'Profil desa',
        'catatan' => 'Isi halaman Profil. Daftar perangkat desa diatur di menu Perangkat desa, angka lahan dan pemerintahan di menu Statistik desa.',
        'kunci' => [
            'profil_ringkas' => ['Ringkasan desa (paragraf pembuka)', 'area'],
            'sejarah'        => ['Sejarah singkat', 'area'],
            'visi'           => ['Visi', 'area'],
            'misi'           => ['Misi (satu baris satu misi). Tulis (ilustrasi) di depan jika belum dari dokumen resmi desa', 'area'],
            'sambutan_kades' => ['Sambutan kepala desa (pisahkan paragraf dengan satu baris kosong)', 'area'],
            'sambutan_nama'  => ['Nama di bawah sambutan', 'text'],
            'foto_kades'     => ['Foto kepala desa (opsional). Kosongkan untuk menggunakan gambar ilustrasi', 'foto'],
            'foto_kades_sumber' => ['Sumber foto kepala desa', 'text'],
            'sambutan_ilustrasi' => ['Tandai sambutan dan foto sebagai ilustrasi (lepas centang setelah menggunakan sambutan dan foto asli kepala desa)', 'cek'],
            'batas_utara'    => ['Batas utara', 'text'],
            'batas_timur'    => ['Batas timur', 'text'],
            'batas_selatan'  => ['Batas selatan', 'text'],
            'batas_barat'    => ['Batas barat', 'text'],
        ],
    ],
    'pengaturan' => [
        'judul' => 'Pengaturan',
        'catatan' => 'Teks umum yang tampil di seluruh website. Perubahan langsung terlihat setelah disimpan.',
        'kunci' => [
            'mode_privat' => ['Siapa yang boleh membuka website?', 'saklar'],
            'nama_desa'   => ['Nama desa', 'text'],
            'kecamatan'   => ['Kecamatan', 'text'],
            'kabupaten'   => ['Kabupaten', 'text'],
            'label_status' => ['Label kecil di atas judul beranda', 'text'],
            'teks_foto_beranda' => ['Keterangan di pojok foto beranda', 'text'],
            'label_foto' => ['Label di pojok setiap foto', 'text'],
            'teks_foto_ilustrasi' => ['Keterangan foto ilustrasi di jendela Sumber dan kredit foto', 'area'],
            'teks_angka_ilustrasi' => ['Keterangan di atas grafik yang angkanya ilustrasi', 'text'],
            'teks_kaki' => ['Teks tentang website di kaki halaman', 'area'],
            'teks_hak_cipta' => ['Kalimat di samping hak cipta (paling bawah)', 'text'],
            'intro_layanan' => ['Teks pembuka bagian Layanan dan keterbukaan', 'area'],
            'intro_aspirasi' => ['Teks pembuka tab Aspirasi dan pengaduan', 'area'],
            'intro_data' => ['Teks pembuka bagian Data desa', 'area'],
            'intro_surat' => ['Teks pembuka tab Layanan surat', 'area'],
            'intro_bansos' => ['Teks pembuka tab Bantuan sosial', 'area'],
            'intro_cuaca' => ['Teks pembuka tab Cuaca', 'area'],
            'intro_cuaca_darat' => ['Keterangan bagian cuaca darat', 'text'],
            'intro_cuaca_laut' => ['Keterangan bagian cuaca laut', 'text'],
            'intro_wisata' => ['Teks pembuka halaman Wisata', 'area'],
            'intro_budaya' => ['Keterangan bagian Budaya dan kesenian', 'text'],
            'intro_wisata_beranda' => ['Keterangan bagian wisata di beranda', 'text'],
            'intro_umkm' => ['Teks pembuka halaman Produk UMKM', 'area'],
            'intro_umkm_beranda' => ['Keterangan bagian produk di beranda', 'text'],
            'intro_umkm_ajukan' => ['Ajakan menitipkan produk', 'area'],
            'intro_kerja' => ['Teks pembuka tab Kerja dan pelatihan', 'area'],
            'intro_kerja_pasang' => ['Ajakan memasang peluang kerja', 'text'],
            'kerja_sumber' => ['Sumber lowongan resmi (satu baris satu sumber: Nama | Keterangan | https://alamat)', 'area'],
            'intro_agenda' => ['Teks pembuka halaman Kabar desa', 'area'],
            'intro_galeri' => ['Teks pembuka halaman Galeri', 'area'],
            'intro_kontak' => ['Teks pembuka halaman Kontak', 'area'],
            'profil_ajakan' => ['Ajakan ikut kegiatan di halaman Profil', 'area'],
            'batas_utara' => ['Batas utara desa (angka ringkas di beranda)', 'text'],
            'teks_rombongan' => ['Keterangan datang rombongan (halaman Wisata)', 'area'],
            'teks_izin_khusus' => ['Keterangan kegiatan yang perlu surat izin', 'text'],
            'wa_rombongan' => ['Contoh pesan WhatsApp rombongan ({wisata} diganti nama tujuan)', 'area'],
            'eko_judul' => ['Judul bagian lingkungan di beranda', 'text'],
            'eko_teks' => ['Teks pembuka bagian lingkungan', 'area'],
            'eko_catatan' => ['Catatan kecil di bawah kartu lingkungan', 'text'],
            'eko_sdg' => ['Nomor SDGs bagian lingkungan (pisahkan koma, misalnya 13, 14, 15)', 'text'],
            'eko_kata_agenda' => ['Kata kunci agenda lingkungan (pisahkan koma)', 'text'],
            'tampil_label_ilustrasi' => ['Tampilkan semua label "ilustrasi" di website (foto, angka, sambutan). Lepas centang untuk menyembunyikan semuanya sekaligus', 'cek'],
            'catatan_dummy' => ['Catatan kecil di footer tentang data contoh (kosongkan bila sudah menggunakan data asli)', 'text'],
            'warna_utama' => ['Warna utama website (judul, tombol, header)', 'warna'],
            'warna_aksen' => ['Warna aksen (tombol penting dan sorotan)', 'warna'],
            'tampil_animasi' => ['Animasi halus saat halaman digulir', 'cek'],
            'tampil_grafik' => ['Tampilkan grafik di Data desa dan Anggaran', 'cek'],
            'sumber_grafik' => ['Sumber data yang ditulis di bawah grafik', 'text'],
            'beranda_akses' => ['Beranda: kartu akses cepat', 'cek'],
            'beranda_pesisir' => ['Beranda: sorotan program pesisir', 'cek'],
            'beranda_berita' => ['Beranda: 3 berita terbaru', 'cek'],
            'beranda_umkm' => ['Beranda: 4 produk UMKM', 'cek'],
            'beranda_angka' => ['Beranda: ringkasan angka desa', 'cek'],
            'beranda_sambutan' => ['Beranda: sambutan kepala desa', 'cek'],
            'beranda_agenda' => ['Beranda: agenda desa', 'cek'],
            'beranda_wisata' => ['Beranda: wisata dan budaya', 'cek'],
            'akses_cepat' => ['Kartu akses cepat di beranda, satu baris satu kartu: Nama | alamat (ikon dipilih otomatis)', 'area'],
            'kaki_judul_1' => ['Judul kolom tautan pertama di footer', 'text'],
            'kaki_tautan_1' => ['Tautan kolom pertama, satu baris: Nama | alamat', 'area'],
            'kaki_judul_2' => ['Judul kolom tautan kedua di footer', 'text'],
            'kaki_tautan_2' => ['Tautan kolom kedua, satu baris: Nama | alamat', 'area'],
            'menu_profil' => ['Nama menu Profil Desa', 'text'],
            'menu_layanan' => ['Nama menu Layanan', 'text'],
            'menu_data-desa' => ['Nama menu Informasi', 'text'],
            'menu_wisata' => ['Nama menu Wisata dan Budaya', 'text'],
            'menu_umkm' => ['Nama menu Ekonomi', 'text'],
            'menu_agenda' => ['Nama menu Kabar Desa', 'text'],
            'menu_kontak' => ['Nama menu Kontak', 'text'],
            'profil_prinsip' => ['Profil: tampilkan bagian "Prinsip website desa ini" dan SDGs', 'cek'],
            'foto_hero_ilustrasi' => ['Tandai foto beranda sebagai "Foto ilustrasi"', 'cek'],
            'hero_judul'  => ['Judul di beranda', 'text'],
            'hero_teks'   => ['Teks pembuka beranda', 'area'],
            'foto_hero'   => ['Foto beranda (opsional). Gunakan foto landscape asli, misalnya pantai atau perahu nelayan. Kosongkan untuk menggunakan gambar ilustrasi', 'foto'],
            'foto_hero_sumber' => ['Sumber foto beranda (siapa pemotret atau dari mana)', 'text'],
            'foto_hero_url' => ['Link sumber foto beranda (opsional)', 'text'],
            'alamat'      => ['Alamat kantor desa', 'text'],
            'jam_layanan' => ['Jam layanan', 'text'],
            'email'       => ['Email desa', 'text'],
            'wa'          => ['Nomor WhatsApp desa', 'text'],
            'lat'         => ['Lintang kantor desa (latitude)', 'text'],
            'lng'         => ['Bujur kantor desa (longitude)', 'text'],
            'gmaps_mymaps' => ['Link peta Google My Maps (opsional). Jika diisi, peta di Profil dan Wisata langsung menampilkan semua titik. Buat di google.com/maps/d, lalu Bagikan > Sematkan, salin alamat https://www.google.com/maps/d/embed?mid=...', 'text'],
            'kredit_foto' => ['Kredit foto lama berbentuk teks (opsional). Lebih rapi gunakan menu Sumber & kredit foto', 'area'],
            'kode_etik_lengkap' => ['Kode etik pengunjung per kelompok (satu baris satu aturan, format: Kelompok|Aturan)', 'area'],
            'kode_etik_umum' => ['Kode etik cadangan (digunakan jika kode etik per kelompok kosong)', 'area'],
            'waktu_kunjung' => ['Waktu terbaik berkunjung secara umum (tampil di Wisata dan Cuaca)', 'area'],
            'catatan_logo' => ['Catatan asal logo (tampil di daftar kredit foto)', 'text'],
            'catatan_data' => ['Catatan di bawah data statistik (sumber dan status data)', 'area'],
            'referensi_data_nama' => ['Nama referensi data (tampil di bawah statistik)', 'text'],
            'referensi_data_url' => ['Link referensi data, misalnya halaman publikasi BPS (tempel link lengkapnya)', 'text'],
            'email_laporan' => ['Email penerima laporan bulanan, misalnya kepala desa (boleh lebih dari satu, pisahkan koma)', 'text'],
            'simpan_data_hari' => ['Lama penyimpanan data pribadi (hari, minimal 30). Setelah itu nama dan kontak dihapus otomatis', 'text'],
            'kontak_privasi' => ['Penanggung jawab data pribadi (tampil di bagian Privasi)', 'text'],
            'kata_terlarang' => ['Kata kasar yang membuat ulasan ditahan untuk ditinjau (pisahkan dengan koma)', 'area'],
        ],
    ],
];
// Pengaturan dibagi per bagian yang bisa dibuka-tutup supaya tidak panjang di HP
$bagianPengaturan = [
    'Status website'       => ['mode_privat'],
    'Tampilan website'     => ['warna_utama', 'warna_aksen', 'tampil_label_ilustrasi', 'catatan_dummy', 'tampil_animasi', 'tampil_grafik', 'sumber_grafik'],
    'Bagian beranda'       => ['beranda_akses', 'beranda_pesisir', 'beranda_berita', 'beranda_umkm', 'beranda_angka', 'beranda_sambutan', 'beranda_agenda', 'beranda_wisata', 'profil_prinsip'],
    'Tautan beranda dan footer' => ['akses_cepat', 'kaki_judul_1', 'kaki_tautan_1', 'kaki_judul_2', 'kaki_tautan_2'],
    'Nama menu'            => ['menu_profil', 'menu_layanan', 'menu_data-desa', 'menu_wisata', 'menu_umkm', 'menu_agenda', 'menu_kontak'],
    'Identitas desa'       => ['nama_desa', 'kecamatan', 'kabupaten'],
    'Beranda'              => ['hero_judul', 'hero_teks', 'foto_hero', 'foto_hero_ilustrasi', 'foto_hero_sumber', 'foto_hero_url'],
    'Kontak dan lokasi'    => ['alamat', 'jam_layanan', 'email', 'wa', 'lat', 'lng', 'gmaps_mymaps'],
    'Wisata dan pengunjung' => ['kode_etik_lengkap', 'kode_etik_umum', 'waktu_kunjung'],
    'Teks keterangan (ilustrasi)' => ['label_status', 'teks_foto_beranda', 'label_foto', 'teks_foto_ilustrasi', 'teks_angka_ilustrasi', 'teks_kaki', 'teks_hak_cipta', 'catatan_logo'],
    'Teks halaman' => ['intro_layanan', 'intro_aspirasi', 'intro_data', 'intro_surat', 'intro_bansos', 'intro_cuaca', 'intro_cuaca_darat', 'intro_cuaca_laut', 'intro_wisata', 'intro_budaya', 'intro_wisata_beranda', 'intro_umkm', 'intro_umkm_beranda', 'intro_umkm_ajukan', 'intro_kerja', 'intro_kerja_pasang', 'kerja_sumber', 'intro_agenda', 'intro_galeri', 'intro_kontak', 'profil_ajakan', 'batas_utara', 'teks_rombongan', 'teks_izin_khusus', 'wa_rombongan', 'eko_judul', 'eko_teks', 'eko_catatan', 'eko_sdg', 'eko_kata_agenda'],
    'Data, sumber, dan kredit' => ['catatan_data', 'referensi_data_nama', 'referensi_data_url', 'kredit_foto'],
    'Privasi dan laporan'  => ['email_laporan', 'simpan_data_hari', 'kontak_privasi', 'kata_terlarang'],
];
$g = $grup[$sub];
if ($sub === 'pengaturan') {
    wajib_super_admin($admin);
}
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $baru = [];
    foreach ($g['kunci'] as $kunci => [$label, $jenisWajib]) {
        $baru[$kunci] = trim((string) ($_POST[$kunci] ?? ''));
        if ($baru[$kunci] === '' && $jenisWajib !== 'cek' && !preg_match('/^(akses_|kaki_|profil_|tampil_|beranda_|tur_|warna_|menu_|catatan_dummy|sejarah_|sumber_grafik)/', $kunci) && !in_array($kunci, ['kredit_foto', 'email_laporan', 'foto_hero', 'foto_kades', 'referensi_data_url', 'referensi_data_nama', 'foto_hero_sumber', 'foto_hero_url', 'foto_kades_sumber', 'catatan_logo', 'gmaps_mymaps', 'label_status', 'kode_etik_umum', 'waktu_kunjung', 'sambutan_kades', 'sambutan_ilustrasi', 'teks_foto_beranda', 'label_foto', 'teks_foto_ilustrasi', 'teks_angka_ilustrasi', 'teks_kaki', 'teks_hak_cipta', 'intro_data', 'intro_surat', 'intro_bansos', 'intro_cuaca', 'intro_cuaca_darat', 'intro_cuaca_laut', 'intro_wisata', 'intro_budaya', 'intro_wisata_beranda', 'intro_umkm', 'intro_umkm_beranda', 'intro_umkm_ajukan', 'intro_kerja', 'intro_kerja_pasang', 'kerja_sumber', 'intro_agenda', 'intro_galeri', 'intro_kontak', 'profil_ajakan', 'batas_utara', 'teks_rombongan', 'teks_izin_khusus', 'wa_rombongan', 'eko_judul', 'eko_teks', 'eko_catatan', 'eko_sdg', 'eko_kata_agenda'], true)) $errors[] = "\"$label\" wajib diisi.";
    }
    if (isset($baru['wa'])) $baru['wa'] = nomor_wa($baru['wa']);
    foreach (['warna_utama', 'warna_aksen'] as $kw) if (!empty($baru[$kw]) && !preg_match('/^#[0-9a-f]{6}$/i', $baru[$kw])) $errors[] = 'Warna ditulis dalam format #RRGGBB, misalnya #0B3C5D.';
    foreach ($g['kunci'] as $kunci => [, $jenisK]) if ($jenisK === 'cek') $baru[$kunci] = !empty($_POST[$kunci]) ? '1' : '0';
    if (!empty($baru['gmaps_mymaps']) && !preg_match('#^https://(www\.)?google\.com/maps/d/#', $baru['gmaps_mymaps'])) $errors[] = 'Link Google My Maps harus diawali https://www.google.com/maps/d/.';
    if (!empty($baru['foto_hero_url']) && !preg_match('#^https?://#', $baru['foto_hero_url'])) $errors[] = 'Link sumber foto beranda harus diawali https://.';
    if (!empty($baru['email_laporan'])) foreach (array_map('trim', explode(',', $baru['email_laporan'])) as $em) if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $errors[] = "Email penerima laporan \"$em\" tidak valid.";
    if (!empty($baru['foto_kades']) && !preg_match('#^(https://|/assets/)#', $baru['foto_kades'])) $errors[] = 'Alamat foto kepala desa harus diawali https:// atau /assets/.';
    if (!empty($baru['foto_hero']) && !preg_match('#^(https://|/assets/)#', $baru['foto_hero'])) $errors[] = 'Alamat foto beranda harus diawali https:// atau /assets/.';
    if (isset($baru['mode_privat']) && !in_array($baru['mode_privat'], ['0', '1'], true)) $errors[] = 'Mode privat diisi 0 atau 1.';
    if (isset($baru['simpan_data_hari']) && (!ctype_digit($baru['simpan_data_hari']) || (int) $baru['simpan_data_hari'] < 30)) $errors[] = 'Lama penyimpanan data pribadi berupa angka hari, minimal 30.';
    if (isset($baru['lat']) && (!is_numeric($baru['lat']) || !is_numeric($baru['lng']))) $errors[] = 'Lintang dan bujur harus berupa angka, contoh -7.205 dan 107.570.';

    if (!$errors) {
        foreach ($baru as $kunci => $nilai) {
            // Perbarui kalau kunci sudah ada, tambahkan kalau belum
            if (q1('SELECT kunci FROM pengaturan WHERE kunci = ?', [$kunci])) {
                q('UPDATE pengaturan SET nilai = ? WHERE kunci = ?', [$nilai, $kunci]);
            } else {
                q('INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?)', [$kunci, $nilai]);
            }
        }
        redirect('/admin/' . $sub . '?ok=' . urlencode($g['judul'] . ' disimpan.'));
    }
}

$judulAdmin = $g['judul'];
$menuAdmin = $sub;
require __DIR__ . '/../../inc/admin-header.php';
?>
<h2><?= e($g['judul']) ?></h2>
<p class="muted small"><?= e($g['catatan']) ?> Tekan judul bagian untuk membuka.</p>
<?php if ($errors): ?>
  <div class="alert alert-err" role="alert"><b>Belum tersimpan:</b><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<?php
$bagianTampil = $sub === 'pengaturan' ? $bagianPengaturan : [$g['judul'] => array_keys($g['kunci'])];
$sudahTampil = array_merge(...array_values($bagianTampil));
$sisa = array_diff(array_keys($g['kunci']), $sudahTampil);
if ($sisa) $bagianTampil['Lainnya'] = array_values($sisa);
$adaError = (bool) $errors;
?>
<form method="post" action="/admin/<?= $sub ?>" style="max-width:760px" class="form-bagian">
  <?= csrf_field() ?>
  <?php $nomorBagian = 0; foreach ($bagianTampil as $namaBagian => $kunciBagian): $nomorBagian++; ?>
  <details class="panel bagian-form" id="<?= e(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $namaBagian))) ?>" <?= $nomorBagian === 1 || $adaError || count($bagianTampil) === 1 ? 'open' : '' ?>>
    <summary><?= e($namaBagian) ?></summary>
  <?php foreach ($kunciBagian as $kunci): if (!isset($g['kunci'][$kunci])) continue; [$label, $jenis] = $g['kunci'][$kunci];
    $nilai = $_POST[$kunci] ?? str_replace('\n', "\n", setting($kunci) !== '' ? setting($kunci) : (TEKS_BAWAAN[$kunci] ?? '')); ?>
    <div class="field">
      <?php if ($jenis === 'cek'): ?>
        <label class="cek-setuju"><input type="checkbox" name="<?= $kunci ?>" value="1" <?= $nilai === '1' ? 'checked' : '' ?>> <span><?= e($label) ?></span></label>
      <?php elseif ($jenis === 'saklar'): ?>
        <fieldset class="saklar-privat">
          <legend><?= e($label) ?></legend>
          <label class="saklar-opsi"><input type="radio" name="<?= $kunci ?>" value="0" <?= $nilai !== '1' ? 'checked' : '' ?>><span><b>Terbuka untuk publik</b><small>Siapa pun dapat membuka website.</small></span></label>
          <label class="saklar-opsi saklar-privat-1"><input type="radio" name="<?= $kunci ?>" value="1" <?= $nilai === '1' ? 'checked' : '' ?>><span><b>Privat, hanya petugas</b><small>Website hanya dapat dibuka petugas yang sudah masuk ke CMS, misalnya saat isi website sedang disiapkan.</small></span></label>
        </fieldset>
      <?php else: ?>
      <label for="k-<?= $kunci ?>"><?= e($label) ?></label>
      <?php endif; ?>
      <?php if ($jenis === 'saklar' || $jenis === 'cek'): ?>
      <?php elseif ($jenis === 'foto'): ?>
        <div class="img-prev" id="prev-<?= $kunci ?>"><?php if ($nilai): ?><img src="<?= e($nilai) ?>" alt="Foto saat ini"><?php endif; ?></div>
        <input type="file" accept="image/jpeg,image/png,image/webp" class="unggah-foto" data-target="k-<?= $kunci ?>" data-preview="prev-<?= $kunci ?>" style="margin-top:10px" aria-label="Pilih file foto">
        <div class="hint unggah-status" id="status-k-<?= $kunci ?>">Format JPG, PNG, atau WebP, maksimal 5 MB.</div>
        <input id="k-<?= $kunci ?>" name="<?= $kunci ?>" value="<?= e($nilai) ?>" placeholder="Atau tempel alamat gambar (https://...)" style="margin-top:8px">
      <?php elseif ($jenis === 'warna'): ?>
        <div class="pilih-warna"><input type="color" id="k-<?= $kunci ?>" name="<?= $kunci ?>" value="<?= e(preg_match('/^#[0-9a-f]{6}$/i', $nilai) ? $nilai : '#0B3C5D') ?>"><code><?= e($nilai) ?></code></div>
      <?php elseif ($jenis === 'area'): ?>
        <textarea id="k-<?= $kunci ?>" name="<?= $kunci ?>" rows="<?= in_array($kunci, ['misi', 'kode_etik_umum', 'kode_etik_lengkap'], true) ? 8 : ($kunci === 'sambutan_kades' ? 12 : 3) ?>"><?= e($nilai) ?></textarea>
      <?php else: ?>
        <input id="k-<?= $kunci ?>" name="<?= $kunci ?>" value="<?= e($nilai) ?>">
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
  </details>
  <?php endforeach; ?>
  <div class="actions aksi-lekat"><button class="btn btn-dark" type="submit">Simpan <?= e(strtolower($g['judul'])) ?></button></div>
</form>
<?php require __DIR__ . '/../../inc/admin-footer.php'; ?>

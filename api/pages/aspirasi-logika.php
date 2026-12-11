<?php
// =========================================================
// LOGIKA ASPIRASI WARGA (12z)
// Dulu di halaman Kontak; sekarang tab "Aspirasi" di kelompok Layanan pada halaman Informasi desa
// (/data-desa?grup=Aspirasi), sesuai masukan juri: aspirasi adalah layanan warga, bukan sekadar kontak.
// Dipanggil data.php SEBELUM header, karena bisa mengalihkan halaman (redirect).
// =========================================================
$kategoriAspirasi = ['Pertanyaan umum', 'Infrastruktur', 'Kebersihan dan lingkungan', 'Pelayanan administrasi', 'Kesehatan', 'Keamanan dan ketertiban', 'Usulan program', 'Bansos (salah sasaran atau usulan penerima)', 'Permohonan informasi publik', 'Lainnya'];
$adu = ['nama' => '', 'wa' => '', 'email' => '', 'kategori' => $kategoriAspirasi[1], 'lokasi' => '', 'isi' => ''];
// Tombol dari tab Pantau bansos membawa ?kategori=Bansos supaya kategorinya langsung terpilih
if (($_GET['kategori'] ?? '') === 'Bansos') $adu['kategori'] = 'Bansos (salah sasaran atau usulan penerima)';
if (($_GET['kategori'] ?? '') === 'Pertanyaan') $adu['kategori'] = 'Pertanyaan umum';
$errorAdu = [];
$anonim = !empty($_POST['anonim']);

// ---------- Aspirasi warga dikirim ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'aspirasi') {
    foreach ($adu as $k => $_) {
        $adu[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    $wa = preg_replace('/\D/', '', $adu['wa']);
    if ($anonim) $adu['nama'] = 'Anonim';
    if (!empty($_POST['website'])) $errorAdu[] = 'Aspirasi tidak dapat diproses.';
    if (mb_strlen($adu['nama']) < 2 || mb_strlen($adu['nama']) > 150) $errorAdu[] = 'Isi nama (2 sampai 150 huruf), atau centang Kirim tanpa nama.';
    if (empty($_POST['setuju_data'])) $errorAdu[] = 'Centang persetujuan penggunaan data agar aspirasi Anda dapat diproses.';
    if ($adu['email'] !== '' && (!filter_var($adu['email'], FILTER_VALIDATE_EMAIL) || strlen($adu['email']) > 150)) $errorAdu[] = 'Alamat email belum benar.';
    if ($wa !== '' && (strlen($wa) < 10 || strlen($wa) > 15)) $errorAdu[] = 'Nomor WhatsApp 10 sampai 15 digit.';
    if (!$anonim && $adu['email'] === '' && $wa === '') $errorAdu[] = 'Isi email atau nomor WhatsApp agar petugas dapat memberi tahu perkembangannya, atau centang Kirim tanpa nama dan simpan kode lacaknya.';
    if (!in_array($adu['kategori'], $kategoriAspirasi, true)) $errorAdu[] = 'Pilih kategori dari daftar.';
    if (mb_strlen($adu['lokasi']) > 150) $errorAdu[] = 'Lokasi maksimal 150 huruf.';
    if (mb_strlen($adu['isi']) < 15 || mb_strlen($adu['isi']) > 2000) $errorAdu[] = 'Ceritakan aspirasi Anda 15 sampai 2.000 huruf.';

    [$fotoAdu, $errorFoto] = siapkan_foto_aspirasi($_FILES['foto'] ?? []);
    $errorAdu = array_merge($errorAdu, $errorFoto);
    $izinPublik = !empty($_POST['izin_publik']) ? 1 : 0;

    if (!$errorAdu) {
        $kode = kode_unik('ADU', 'aspirasi');
        try {
            q('INSERT INTO aspirasi (kode, nama, wa, email, kategori, lokasi, isi, izin_publik) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$kode, $adu['nama'], $wa, $adu['email'], $adu['kategori'], $adu['lokasi'], $adu['isi'], $izinPublik]);
        } catch (Throwable $e) { // migrasi 12m belum dijalankan
            q('INSERT INTO aspirasi (kode, nama, wa, email, kategori, lokasi, isi) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$kode, $adu['nama'], $wa, $adu['email'], $adu['kategori'], $adu['lokasi'], $adu['isi']]);
        }
        $idBaru = (int) q1('SELECT id FROM aspirasi WHERE kode = ?', [$kode])['id'];
        catat_riwayat_aspirasi($idBaru, 'Diterima');
        if ($fotoAdu) { try { simpan_foto_aspirasi($idBaru, $fotoAdu); } catch (Throwable $e) {} }
        require_once __DIR__ . '/../inc/email.php';
        if ($adu['email'] !== '') email_aspirasi($kode);
        email_admin_aspirasi_baru($kode);
        redirect('/data-desa?grup=Aspirasi&adu=' . urlencode($kode) . '&baru=1#aspirasi');
    }
}

// ---------- Penilaian kepuasan setelah aspirasi selesai ----------
$errorSurveiAdu = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'survei') {
    $kodeSv = strtoupper(trim((string) ($_POST['kode'] ?? '')));
    $errorSurveiAdu = simpan_survei('aspirasi', $kodeSv, (int) ($_POST['nilai'] ?? 0), (string) ($_POST['komentar'] ?? ''));
    if (!$errorSurveiAdu) redirect('/data-desa?grup=Aspirasi&adu=' . urlencode($kodeSv) . '#aspirasi');
    $_GET['adu'] = $kodeSv;
}

// ---------- "Saya juga mengalami" di Papan Aspirasi ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'dukung') {
    $idDukung = (int) ($_POST['id'] ?? 0);
    $target = q1('SELECT id FROM aspirasi WHERE id = ? AND publik = 1 AND izin_publik = 1', [$idDukung]);
    if ($target && empty($_POST['website'])) {
        try {
            q('INSERT INTO aspirasi_dukung (aspirasi_id, sidik) VALUES (?, ?)', [$idDukung, sidik_pengunjung()]);
            q('UPDATE aspirasi SET dukungan = dukungan + 1 WHERE id = ?', [$idDukung]);
        } catch (Throwable $e) { /* perangkat ini sudah pernah mendukung */ }
    }
    $balik = array_intersect_key($_GET, array_flip(['papan', 'kat', 'hal']));
    redirect('/data-desa?' . http_build_query(['grup' => 'Aspirasi'] + $balik + ['didukung' => $idDukung]) . '#adu-' . $idDukung);
}

$kodeCek = strtoupper(trim((string) ($_GET['adu'] ?? '')));
$hasilAdu = $kodeCek !== '' ? q1('SELECT id, kode, kategori, lokasi, isi, status, tanggapan, dibuat_pada, diperbarui_pada FROM aspirasi WHERE kode = ?', [$kodeCek]) : null;

// ---------- Papan Aspirasi: semua laporan yang diizinkan pengirim dan sudah diperiksa petugas ----------
$statusPapan = ['Diterima', 'Diproses', 'Selesai', 'Ditolak'];
$papanStatus = in_array($_GET['papan'] ?? '', $statusPapan, true) ? $_GET['papan'] : '';
$papanKat = in_array($_GET['kat'] ?? '', $kategoriAspirasi, true) ? $_GET['kat'] : '';
$papanHal = max(1, (int) ($_GET['hal'] ?? 1));
$perHal = 6;
$papan = []; $papanTotal = 0; $hitungPapan = []; $menungguPeriksa = 0; $rataHari = null; $fotoPapan = [];
try {
    $syarat = 'publik = 1 AND izin_publik = 1'; $arg = [];
    if ($papanStatus) { $syarat .= ' AND status = ?'; $arg[] = $papanStatus; }
    if ($papanKat) { $syarat .= ' AND kategori = ?'; $arg[] = $papanKat; }
    $papanTotal = (int) q1("SELECT COUNT(*) AS n FROM aspirasi WHERE $syarat", $arg)['n'];
    $papan = q("SELECT id, kategori, lokasi, isi, status, tanggapan, dukungan, dibuat_pada, diperbarui_pada FROM aspirasi WHERE $syarat ORDER BY COALESCE(diperbarui_pada, dibuat_pada) DESC, id DESC LIMIT $perHal OFFSET " . (($papanHal - 1) * $perHal), $arg);
    foreach (q('SELECT status, COUNT(*) AS n FROM aspirasi WHERE publik = 1 AND izin_publik = 1 GROUP BY status') as $h) $hitungPapan[$h['status']] = (int) $h['n'];
    $menungguPeriksa = (int) q1("SELECT COUNT(*) AS n FROM aspirasi WHERE izin_publik = 1 AND publik = 0 AND status = 'Diterima'")['n'];
    $lamaSelesai = [];
    foreach (q("SELECT dibuat_pada, diperbarui_pada FROM aspirasi WHERE status = 'Selesai' AND diperbarui_pada IS NOT NULL") as $r) {
        $lamaSelesai[] = max(0, (strtotime($r['diperbarui_pada']) - strtotime($r['dibuat_pada'])) / 86400);
    }
    if ($lamaSelesai) $rataHari = max(1, (int) round(array_sum($lamaSelesai) / count($lamaSelesai)));
    if ($papan) {
        $idPapan = implode(',', array_map(fn($r) => (int) $r['id'], $papan));
        foreach (q("SELECT id, aspirasi_id FROM aspirasi_foto WHERE aspirasi_id IN ($idPapan) ORDER BY id") as $f) $fotoPapan[$f['aspirasi_id']][] = (int) $f['id'];
    }
} catch (Throwable $e) { /* migrasi 12m belum dijalankan: papan disembunyikan */ }
$fotoLacak = [];
if ($hasilAdu) { try { $fotoLacak = array_map(fn($r) => (int) $r['id'], q('SELECT id FROM aspirasi_foto WHERE aspirasi_id = ? ORDER BY id', [$hasilAdu['id']])); } catch (Throwable $e) {} }
$didukung = (int) ($_GET['didukung'] ?? 0);
$urlPapan = function (array $ubah) use ($papanStatus, $papanKat): string {
    $q = array_filter(array_merge(['papan' => $papanStatus, 'kat' => $papanKat], $ubah), fn($v) => $v !== '' && $v !== null && $v !== 1);
    return '/data-desa?' . http_build_query(['grup' => 'Aspirasi'] + $q) . '#papan';
};
$jumlahSelesai = (int) q1("SELECT COUNT(*) AS n FROM aspirasi WHERE status = 'Selesai'")['n'];
$jumlahAspirasi = (int) q1('SELECT COUNT(*) AS n FROM aspirasi')['n'];
$hariSimpan = $hariSimpan ?? max(30, (int) setting('simpan_data_hari'));

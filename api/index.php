<?php
// =========================================================
// ROUTER: semua alamat website masuk ke file ini (lihat vercel.json),
// lalu file ini memilih halaman mana yang ditampilkan.
// =========================================================
date_default_timezone_set('Asia/Jakarta'); // tanggal & jam mengikuti WIB, bukan jam server
require __DIR__ . '/config.php';
require __DIR__ . '/inc/helpers.php';

// Contoh: "/wisata/curug" -> ['wisata', 'curug']
$path  = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = $path === '' ? [] : explode('/', $path);
$depan = $parts[0] ?? '';

// ---------- Gerbang privat: semua halaman wajib password selama SITE_PASSWORD diisi ----------
require __DIR__ . '/inc/gerbang.php';
if (gerbang_periksa($path)) {
    return;
}

// ---------- Manifest untuk ikon pintasan di HP (display: browser, bukan aplikasi) ----------
// sw.js hanya membersihkan service worker lama (fitur offline dihapus di 12x)
if ($path === 'sw.js') {
    header('Content-Type: application/javascript; charset=utf-8');
    header('Cache-Control: no-cache');
    header('Service-Worker-Allowed: /');
    readfile(__DIR__ . '/pwa/sw.js');
    return;
}
if ($path === 'manifest.webmanifest') {
    try { $namaApp = setting('nama_desa'); } catch (Throwable $e) { $namaApp = 'Desa Marga Mulya'; }
    header('Content-Type: application/manifest+json; charset=utf-8');
    echo json_encode([
        'name' => $namaApp, 'short_name' => mb_strimwidth(str_replace('Desa ', '', $namaApp), 0, 12, ''),
        'description' => 'Wisata, layanan warga, dan informasi ' . $namaApp,
        'lang' => 'id', 'start_url' => '/', 'scope' => '/', 'display' => 'browser',
        'background_color' => '#F4F7F9', 'theme_color' => '#0B3C5D',
        'icons' => [
            ['src' => '/assets/img/ikon-192.png', 'sizes' => '192x192', 'type' => 'image/png'],
            ['src' => '/assets/img/ikon-512.png', 'sizes' => '512x512', 'type' => 'image/png'],
            ['src' => '/assets/img/ikon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return;
}

// Daftar alamat dan file halamannya (di folder pages/)
$rute = [
    ''          => 'home',
    'profil'    => 'profil',
    'data-desa' => 'data',
    'wisata'    => 'wisata',
    'umkm'      => 'umkm',
    'agenda'    => 'agenda',
    'galeri'    => 'galeri',
    'kontak'    => 'kontak',
    'asisten'   => 'asisten', // bukan halaman: jawaban Asisten Desa (JSON)
    'unduh-data' => 'unduh-data', // bukan halaman: unduhan CSV statistik desa untuk umum
    'foto-aspirasi' => 'foto-aspirasi', // bukan halaman: foto laporan warga dari database
    'foto' => 'foto', // bukan halaman: foto unggahan warga (produk UMKM) dari database
    'laporan-otomatis' => 'laporan-otomatis', // bukan halaman: dipanggil Vercel Cron tiap tanggal 1
];

// Fitur reservasi dihentikan (12s): alamat lama diarahkan ke keterangan datang rombongan di halaman Wisata
// 12w: Cuaca dan Kerja kini bagian dari halaman lain (batas 10 halaman publik); alamat lama tetap jalan
// 12z: aspirasi pindah dari Kontak ke Informasi desa; tautan lama (misalnya kode lacak di email) tetap jalan
if ($depan === 'kontak' && (isset($_GET['adu']) || isset($_GET['papan']) || isset($_GET['kategori'])) && $_SERVER['REQUEST_METHOD'] === 'GET') {
    redirect('/data-desa?' . http_build_query(['grup' => 'Aspirasi'] + array_intersect_key($_GET, array_flip(['adu', 'papan', 'kat', 'hal', 'kategori']))) . '#aspirasi');
}
if ($depan === 'cuaca') {
    redirect('/data-desa?grup=Cuaca#cuaca');
}
if ($depan === 'kerja') {
    $sisa = array_intersect_key($_GET, ['cek' => 1, 'baru' => 1]);
    redirect('/umkm?' . http_build_query(['bagian' => 'kerja'] + $sisa));
}
if ($depan === 'reservasi' || $depan === 'kuota') {
    redirect('/wisata#rombongan');
}
if ($depan === 'admin') {
    $halaman = 'admin/index';   // semua alamat /admin/... diatur oleh pages/admin/index.php
} elseif ($depan === 'wisata' && isset($parts[1])) {
    $halaman = 'wisata-detail';
    $slug = $parts[1];
} elseif ($depan === 'umkm' && isset($parts[1]) && ctype_digit($parts[1])) {
    $halaman = 'umkm-detail'; // 13: detail produk UMKM, satu template untuk semua produk
    $idUmkm = (int) $parts[1];
} elseif (isset($rute[$depan]) && count($parts) <= 1) {
    $halaman = $rute[$depan];
} else {
    $halaman = '404';
}

$file = __DIR__ . '/pages/' . $halaman . '.php';
if (!is_file($file)) {
    $file = __DIR__ . '/pages/404.php';
}
if (basename($file) === '404.php') {
    http_response_code(404);
}

// 13e: foto dari Cloudinary otomatis diperkecil dan dikompres (format WebP/AVIF sesuai browser, lebar maks 1400px)
// supaya halaman cepat dimuat, tanpa mengubah alamat foto yang disimpan di database.
ob_start(fn($html) => preg_replace('#(https://res\.cloudinary\.com/[^/"\'\s]+/image/upload/)(?!(?:[a-z]{1,2}_[^/]*,?)+/)#', '$1f_auto,q_auto,c_limit,w_1400/', $html)); // tampung dulu hasil halaman, supaya bisa dibatalkan kalau ada error
try {
    require $file;
    ob_end_flush();
} catch (Throwable $e) {
    // Database atau pengaturan bermasalah: buang halaman setengah jadi, tampilkan pesan yang jelas
    ob_end_clean();
    http_response_code(500);
    $pesanError = $e->getMessage();
    // Catat detail lengkap ke log server (Vercel: Project > Logs) tanpa menampilkannya ke pengunjung
    error_log('[marga-mulya] ' . get_class($e) . ': ' . $pesanError . ' di ' . $e->getFile() . ':' . $e->getLine());
    // Jenis gangguan yang aman ditampilkan, supaya tim tahu harus memperbaiki apa
    $jenisError = match (true) {
        (bool) preg_match("/doesn't exist|Unknown column|no such table|no such column|Base table or view not found/i", $pesanError) => 'struktur',
        (bool) preg_match('/APP_SECRET/', $pesanError) => 'secret',
        (bool) preg_match('/SQLSTATE\[HY000\] \[\d+\]|Connection refused|getaddrinfo|Access denied|timed out/i', $pesanError) => 'koneksi',
        default => 'lain',
    };
    require __DIR__ . '/pages/error-db.php';
}

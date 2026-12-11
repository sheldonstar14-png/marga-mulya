-- =========================================================
-- BERSIHKAN DATA UJI COBA (12y). Jalankan SEKALI tepat sebelum submit, SETELAH isi-tambahan.sql.
-- Menghapus semua isian dari formulir (surat, aspirasi, relawan, survei, ulasan, pengajuan produk,
-- peluang kerja kiriman warga, antrean), termasuk data yang dimasukkan tim saat mencoba,
-- lalu mengisi ulang contoh yang rapi. Semua nama di bawah KARANGAN, nomor WA palsu (0812000xxxxx).
-- TIDAK menyentuh konten (berita, wisata, budaya, UMKM tayang, galeri, foto, statistik, pengaturan)
-- dan TIDAK mengubah akun petugas atau kata sandi.
-- =========================================================

DELETE FROM relawan;
DELETE FROM foto_unggah WHERE id IN (SELECT foto_id FROM pengajuan_umkm WHERE status <> 'Diterbitkan' AND foto_id IS NOT NULL);
DELETE FROM pengajuan_umkm WHERE status <> 'Diterbitkan';
DELETE FROM survei;
DELETE FROM aspirasi_dukung;
DELETE FROM aspirasi_foto;
DELETE FROM aspirasi_riwayat;
DELETE FROM aspirasi;
DELETE FROM pesanan_umkm_item;
DELETE FROM pesanan_umkm;
DELETE FROM antrean;
DELETE FROM surat;
DELETE FROM permintaan_data;
DELETE FROM ulasan;
DELETE FROM reservasi;
DELETE FROM pesan;
DELETE FROM ulasan_umkm;
-- Peluang kerja: contoh bawaan (id 1 sampai 10) dipertahankan, kiriman uji coba dihapus
DELETE FROM loker WHERE id > 10;
UPDATE loker SET status = 'Tayang', catatan = '' WHERE id <= 10;

-- ---------- Pengajuan surat (status bervariasi) ----------
INSERT INTO surat (kode, layanan_id, layanan_nama, nama, wa, email, keperluan, status, catatan, dibuat_pada)
SELECT 'SRT-4KX9PQ', id, nama, 'Rina Marlina', '081200000021', '', 'Melamar kerja di pabrik', 'Siap diambil', 'Surat sudah ditandatangani. Bawa KTP asli saat mengambil.', DATE_SUB(CURDATE(), INTERVAL 2 DAY) FROM layanan WHERE nama = 'Surat keterangan domisili' LIMIT 1;
INSERT INTO surat (kode, layanan_id, layanan_nama, nama, wa, email, keperluan, status, catatan, dibuat_pada)
SELECT 'SRT-7HN2WD', id, nama, 'Agus Setiawan', '081200000022', '', 'Keringanan biaya sekolah anak', 'Diproses', 'Menunggu kunjungan rumah petugas kesejahteraan.', DATE_SUB(CURDATE(), INTERVAL 3 DAY) FROM layanan WHERE nama = 'Surat keterangan tidak mampu (SKTM)' LIMIT 1;
INSERT INTO surat (kode, layanan_id, layanan_nama, nama, wa, email, keperluan, status, catatan, dibuat_pada)
SELECT 'SRT-9PL4TX', id, nama, 'Darmi', '081200000023', '', 'Mengajukan pinjaman modal usaha kerupuk', 'Selesai', 'Surat sudah diambil. Semoga usahanya lancar.', DATE_SUB(CURDATE(), INTERVAL 9 DAY) FROM layanan WHERE nama = 'Surat keterangan usaha' LIMIT 1;
INSERT INTO surat (kode, layanan_id, layanan_nama, nama, wa, email, keperluan, status, catatan, dibuat_pada)
SELECT 'SRT-3MB7RC', id, nama, 'Hendra Gunawan', '081200000024', '', 'Melamar kerja sebagai satpam', 'Diterima', NULL, DATE_SUB(CURDATE(), INTERVAL 1 DAY) FROM layanan WHERE nama = 'Surat pengantar SKCK' LIMIT 1;
INSERT INTO surat (kode, layanan_id, layanan_nama, nama, wa, email, keperluan, status, catatan, dibuat_pada)
SELECT 'SRT-8QW5NE', id, nama, 'Tim KKN Universitas Contoh', '081200000025', '', 'KKN tematik pengolahan hasil perikanan, 4 minggu', 'Diproses', 'Petugas menjadwalkan pertemuan dengan kelompok nelayan.', DATE_SUB(CURDATE(), INTERVAL 4 DAY) FROM layanan WHERE nama LIKE 'Izin%' LIMIT 1;
INSERT INTO surat (kode, layanan_id, layanan_nama, nama, wa, email, keperluan, status, catatan, dibuat_pada)
SELECT 'SRT-6TJ2LA', id, nama, 'Siti Aminah', '081200000026', '', 'Penambahan anggota keluarga (bayi baru lahir)', 'Selesai', 'Pengantar sudah diambil, lanjutkan ke Disdukcapil.', DATE_SUB(CURDATE(), INTERVAL 12 DAY) FROM layanan WHERE nama = 'Pengantar perubahan Kartu Keluarga' LIMIT 1;

-- ---------- Aspirasi warga ----------
INSERT INTO aspirasi (kode, nama, wa, email, kategori, lokasi, isi, status, tanggapan, publik, izin_publik, dukungan, diperbarui_pada) VALUES
('ADU-7KQ2PA', 'Warga RW 04', '', '', 'Infrastruktur', 'Jalan usaha tani RW 03', 'Jalan tanah di tengah sawah licin dan berlumpur setiap hujan, motor petani pengangkut gabah sering terperosok.', 'Selesai', 'Sudah dibangun rabat beton dari Dana Desa 2026. Terima kasih atas laporannya.', 1, 1, 9, CURRENT_TIMESTAMP),
('ADU-M3XT8B', 'Warga RW 02', '', '', 'Kebersihan dan lingkungan', 'Saluran dekat Balai RW 02', 'Banyak sampah plastik menyumbat saluran air setelah hari pasar.', 'Selesai', 'Kerja bakti bersama warga sudah dilakukan dan jadwal angkut sampah pasar ditambah menjadi dua kali seminggu.', 1, 1, 5, CURRENT_TIMESTAMP),
('ADU-P4LN7D', '', '', '', 'Infrastruktur', 'Gang RT 05 dekat pos ronda', 'Lampu jalan mati sejak dua minggu, gang jadi gelap saat warga pulang dari sawah.', 'Diproses', 'Petugas sudah mengecek, lampu baru dipasang pekan ini bersama Linmas.', 1, 1, 7, CURRENT_TIMESTAMP),
('ADU-T6HC3G', 'Warga RW 01', '', '', 'Pelayanan administrasi', 'Kantor desa', 'Antrean di kantor desa sering panjang di hari Senin pagi.', 'Selesai', 'Kini tersedia nomor antrean lewat QR di meja layanan dan pengajuan surat online, sehingga warga cukup datang saat surat siap.', 1, 1, 4, CURRENT_TIMESTAMP),
('ADU-W5ZR8H', '', '', '', 'Kebersihan dan lingkungan', 'Area warung Pantai Pasir Putih', 'Tempat sampah di area warung pantai penuh setiap akhir pekan, sampah plastik terbawa ke laut.', 'Diterima', NULL, 0, 1, 0, CURRENT_TIMESTAMP),
('ADU-X9DF4J', 'Pemuda Karang Taruna', '', '', 'Usulan program', 'Lapangan desa', 'Usul lomba foto pantai dan sawah untuk promosi wisata desa di media sosial.', 'Diterima', NULL, 0, 1, 0, CURRENT_TIMESTAMP);

-- ---------- Relawan untuk agenda lingkungan yang akan datang ----------
INSERT INTO relawan (agenda_id, agenda_judul, nama, wa, asal) SELECT id, judul, 'Ujang Sumarna', '081200000301', 'RT 03' FROM agenda WHERE judul LIKE 'Tanam mangrove%' ORDER BY tanggal DESC LIMIT 1;
INSERT INTO relawan (agenda_id, agenda_judul, nama, wa, asal) SELECT id, judul, 'Karang Taruna RW 02', '081200000302', 'RW 02' FROM agenda WHERE judul LIKE 'Tanam mangrove%' ORDER BY tanggal DESC LIMIT 1;
INSERT INTO relawan (agenda_id, agenda_judul, nama, wa, asal) SELECT id, judul, 'Salsa Aulia', '081200000303', 'Pengunjung' FROM agenda WHERE judul LIKE 'Tanam mangrove%' ORDER BY tanggal DESC LIMIT 1;
INSERT INTO relawan (agenda_id, agenda_judul, nama, wa, asal) SELECT id, judul, 'Kelompok Nelayan Marga Mulya', '081200000304', 'RW 03' FROM agenda WHERE judul LIKE 'Gotong royong bersih pantai%' ORDER BY tanggal DESC LIMIT 1;
INSERT INTO relawan (agenda_id, agenda_judul, nama, wa, asal) SELECT id, judul, 'Fajar Nugraha', '081200000305', 'Pemuda RW 01' FROM agenda WHERE judul LIKE 'Gotong royong bersih pantai%' ORDER BY tanggal DESC LIMIT 1;

-- ---------- Survei kepuasan ----------
INSERT INTO survei (jenis, kode, layanan, nilai, komentar, tampil) VALUES
('surat', 'SRT-9PL4TX', 'Surat keterangan usaha', 5, 'Cepat, sehari jadi. Tidak perlu bolak-balik ke kantor desa.', 1),
('surat', 'SRT-6TJ2LA', 'Pengantar perubahan Kartu Keluarga', 4, 'Di desa cepat, tinggal lanjut ke Disdukcapil.', 1),
('aspirasi', 'ADU-7KQ2PA', 'Infrastruktur', 5, 'Jalan sawah sudah dibeton, terima kasih sudah ditindaklanjuti.', 1),
('aspirasi', 'ADU-T6HC3G', 'Pelayanan administrasi', 5, 'Sekarang tidak perlu antre lama di hari Senin.', 1);

-- ---------- Ulasan produk UMKM ----------
INSERT INTO ulasan_umkm (umkm_id, usaha, nama, bintang, komentar, tampil) SELECT id, nama_usaha, 'Rara', 5, 'Kerupuknya renyah dan rasa ikannya terasa. Sampai di rumah masih utuh.', 1 FROM umkm WHERE nama_usaha LIKE 'Kerupuk Ikan%' LIMIT 1;
INSERT INTO ulasan_umkm (umkm_id, usaha, nama, bintang, komentar, tampil) SELECT id, nama_usaha, 'Dimas', 5, 'Minyaknya jernih dan wangi kelapa. Saya pakai untuk menumis dan membuat kue.', 1 FROM umkm WHERE nama_usaha LIKE 'Minyak Kelapa%' LIMIT 1;
INSERT INTO ulasan_umkm (umkm_id, usaha, nama, bintang, komentar, tampil) SELECT id, nama_usaha, 'Nadia', 4, 'Mangkuknya rapi dan halus. Pengirimannya agak lama, tapi penjualnya responsif.', 1 FROM umkm WHERE nama_usaha LIKE 'Kerajinan Batok%' LIMIT 1;

-- ---------- Pengajuan produk dan peluang kerja yang menunggu diperiksa (supaya dashboard terlihat bekerja) ----------
INSERT INTO pengajuan_umkm (kode, nama_usaha, kategori, produk, harga, satuan, pemilik, wa, deskripsi, status) VALUES
('PRD-4TQ8MA', 'Ikan Asin Bu Romlah (ilustrasi)', 'Olahan hasil laut', 'Ikan asin teri jengki', 25000, '250 g', 'Bu Romlah, RT 02 (ilustrasi)', '6281200000401', 'Teri dari nelayan Marga Mulya, dijemur dua hari di para-para bambu.', 'Menunggu'),
('PRD-7HD2KE', 'Terasi Udang Rebon Pak Darta (ilustrasi)', 'Olahan hasil laut', 'Terasi udang rebon', 15000, '100 g', 'Pak Darta, RT 09 (ilustrasi)', '6281200000402', 'Terasi tumbuk dari rebon segar tanpa pewarna.', 'Menunggu');
INSERT INTO loker (id, kode, jenis, judul, pemberi, lokasi, waktu_kerja, upah, kebutuhan, syarat, cara_daftar, wa, tautan, batas, status, catatan, ilustrasi)
VALUES (11, 'LKR-1011', 'Kerja di desa', 'Penjahit jaring nelayan (ilustrasi)', 'Kelompok Nelayan Mina Bahari, RT 05 (ilustrasi)', 'Dermaga nelayan RW 03', 'Harian', 'Rp90.000 per hari', 2, 'Dapat menjahit atau memperbaiki jaring\nBersedia bekerja pagi hari', 'Hubungi ketua kelompok lewat WhatsApp', '6281200000250', '', DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'Menunggu', '', 1);

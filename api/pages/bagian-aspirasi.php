<?php
// Tampilan aspirasi (12z): form, lacak kode, dan papan aspirasi. Variabelnya disiapkan aspirasi-logika.php.
?>
<div id="aspirasi">
  <p class="small" style="margin:0 0 14px">Dapat dilengkapi foto. <a href="#papan">Lihat Papan Aspirasi</a><?php if ($jumlahAspirasi): ?> · <b><?= $jumlahSelesai ?></b> dari <?= $jumlahAspirasi ?> aspirasi sudah selesai ditindaklanjuti<?php endif; ?></p>

  <div class="split">
    <form class="panel" method="post" action="/data-desa?grup=Aspirasi#aspirasi" enctype="multipart/form-data">
      <input type="hidden" name="aksi" value="aspirasi">
      <?php if ($errorAdu): ?>
        <div class="alert alert-err" role="alert"><b>Aspirasi belum terkirim:</b><ul><?php foreach ($errorAdu as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <div class="field"><label for="a-kategori">Kategori</label>
        <select id="a-kategori" name="kategori"><?php foreach ($kategoriAspirasi as $k): ?><option <?= $k === $adu['kategori'] ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?></select>
        <div class="hint">Ingin bertanya kepada petugas? Pilih <b>Pertanyaan umum</b>. Ingin meminta salinan dokumen desa, misalnya rincian anggaran? Pilih <b>Permohonan informasi publik</b>.</div>
      </div>
      <div class="field"><label for="a-lokasi">Lokasi (opsional)</label><input id="a-lokasi" name="lokasi" value="<?= e($adu['lokasi']) ?>" maxlength="150" placeholder="Contoh: jalan depan SD, RW 03"></div>
      <div class="field"><label for="a-isi">Ceritakan aspirasi atau masalahnya</label><textarea id="a-isi" name="isi" rows="5" maxlength="2000" required placeholder="Apa yang terjadi, sejak kapan, dan apa harapan Anda"><?= e($adu['isi']) ?></textarea></div>
      <div class="field foto-lapor">
        <label for="a-foto">Foto pendukung (opsional, maksimal 3)</label>
        <input id="a-foto" name="foto[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
        <div class="hint">Foto jalan rusak, sampah menumpuk, atau lampu mati membantu petugas bertindak lebih cepat. Foto diperkecil otomatis dan data lokasi di dalam foto dihapus. Hindari memotret wajah orang.</div>
        <div class="foto-pratinjau" id="fotoPratinjau" aria-live="polite"></div>
      </div>
      <label class="cek-setuju"><input type="checkbox" name="anonim" value="1" id="a-anonim" <?= $anonim ? 'checked' : '' ?>> <span><b>Kirim tanpa nama.</b> Anda cukup menyimpan kode lacak. Cocok jika Anda khawatir identitas Anda diketahui.</span></label>
      <div class="field" id="a-identitas"><label for="a-nama">Nama</label><input id="a-nama" name="nama" value="<?= e($anonim ? '' : $adu['nama']) ?>" maxlength="150">
        <div class="hint">Nama dan kontak Anda hanya terlihat oleh petugas desa, tidak ditampilkan di website.</div></div>
      <div class="grid g2" style="gap:12px">
        <div class="field"><label for="a-email">Email</label><input id="a-email" name="email" type="email" value="<?= e($adu['email']) ?>" maxlength="150" placeholder="nama@gmail.com"></div>
        <div class="field"><label for="a-wa">WhatsApp</label><input id="a-wa" name="wa" value="<?= e($adu['wa']) ?>" inputmode="tel" placeholder="08xxxxxxxxxx"></div>
      </div>
      <p class="hint" style="margin-top:-6px">Isi salah satu, email atau WhatsApp, agar kabar perkembangan dapat dikirim. Boleh dikosongkan jika mengirim tanpa nama.</p>
      <label class="cek-setuju"><input type="checkbox" name="izin_publik" value="1" <?= $_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($_POST['izin_publik']) ? 'checked' : '' ?>> <span><b>Tampilkan di Papan Aspirasi</b> agar warga lain dapat ikut memantau. Nama dan kontak Anda tidak pernah ditampilkan, dan petugas memeriksa isinya terlebih dahulu.</span></label>
    <label class="cek-setuju"><input type="checkbox" name="setuju_data" value="1" required id="setuju-aspirasi"> <span>Saya setuju data ini digunakan desa untuk menanggapi permintaan saya, sesuai <a href="#privasi">kebijakan privasi</a>.</span></label>
      <div class="hp" aria-hidden="true"><label for="website2">Jangan diisi</label><input id="website2" name="website" tabindex="-1" autocomplete="off"></div>
      <button class="btn btn-main" type="submit">Kirim aspirasi</button>
    </form>

    <div>
      <div class="panel">
        <h3>Lacak aspirasi</h3>
        <form method="get" action="/data-desa#aspirasi" class="grid" style="grid-template-columns:minmax(0,1fr) auto;gap:10px;align-items:end"><input type="hidden" name="grup" value="Aspirasi">
          <div><label for="adu">Kode aspirasi</label><input id="adu" name="adu" value="<?= e($kodeCek) ?>" placeholder="Contoh: ADU-7KQ2PA"></div>
          <button class="btn btn-dark" type="submit">Lacak</button>
        </form>
        <?php if ($kodeCek !== ''): ?>
          <?php if ($hasilAdu):
            $tahap = $hasilAdu['status'] === 'Ditolak' ? ['Diterima', 'Ditolak'] : ['Diterima', 'Diproses', 'Selesai'];
            $posisi = array_search($hasilAdu['status'], $tahap, true); ?>
            <div class="hasil-adu" role="status">
              <?php if (isset($_GET['baru'])): ?>
                <div class="alert alert-ok">Aspirasi terkirim. Simpan kode <b><?= e($hasilAdu['kode']) ?></b> untuk melacak perkembangannya.</div>
              <?php endif; ?>
              <p style="margin:14px 0 4px"><b><?= e($hasilAdu['kode']) ?></b> <span class="tag"><?= e($hasilAdu['kategori']) ?></span></p>
              <p class="small muted" style="margin:0">Dikirim <?= tgl(substr((string) $hasilAdu['dibuat_pada'], 0, 10)) ?><?= $hasilAdu['lokasi'] ? ', ' . e($hasilAdu['lokasi']) : '' ?></p>
              <ol class="steps" aria-label="Tahap tindak lanjut">
                <?php foreach ($tahap as $i => $t): ?><li class="<?= $i <= $posisi ? 'done' : '' ?> <?= $t === 'Ditolak' ? 'bad' : '' ?>"><?= $t ?></li><?php endforeach; ?>
              </ol>
              <ul class="jejak" aria-label="Riwayat laporan">
                <?php foreach (riwayat_aspirasi($hasilAdu) as $r): ?>
                  <li><b><?= e($r['status']) ?></b> <span class="muted"><?= tgl(substr((string) $r['dibuat_pada'], 0, 10)) ?></span></li>
                <?php endforeach; ?>
              </ul>
              <?php if ($hasilAdu['status'] === 'Selesai'): ?><?= survei_form('aspirasi', $hasilAdu['kode'], '/data-desa?grup=Aspirasi#aspirasi', $errorSurveiAdu) ?><?php endif; ?>
              <?php if ($fotoLacak): ?><div class="foto-adu"><?php foreach ($fotoLacak as $fid): ?><a href="/foto-aspirasi?id=<?= $fid ?>&amp;k=<?= urlencode($hasilAdu['kode']) ?>" target="_blank"><img src="/foto-aspirasi?id=<?= $fid ?>&amp;k=<?= urlencode($hasilAdu['kode']) ?>" alt="Foto laporan" loading="lazy" width="96" height="72"></a><?php endforeach; ?></div><?php endif; ?>
              <?php if ($hasilAdu['tanggapan']): ?>
                <div class="tanggapan"><b>Tanggapan petugas</b><p><?= nl2br(e($hasilAdu['tanggapan'])) ?></p></div>
              <?php else: ?>
                <p class="small muted">Belum ada tanggapan. Petugas biasanya meninjau dalam 3 hari kerja.</p>
              <?php endif; ?>
            </div>
          <?php else: ?>
            <div class="alert alert-err" role="alert" style="margin-top:14px">Kode <?= e($kodeCek) ?> tidak ditemukan. Periksa kembali, kodenya diawali ADU-.</div>
          <?php endif; ?>
        <?php endif; ?>
      </div>

    </div>
  </div>

  <?php if ($hitungPapan || $menungguPeriksa): ?>
  <section class="papan" id="papan" aria-labelledby="judul-papan">
    <div class="head-row" style="align-items:flex-end">
      <div>
        <h2 id="judul-papan">Papan Aspirasi</h2>
        <p class="muted" style="margin:4px 0 0;max-width:68ch">Semua orang dapat melihat laporan warga dan sampai mana tindak lanjutnya, tanpa perlu kode. Nama dan kontak pelapor tidak pernah ditampilkan.</p>
      </div>
    </div>
    <div class="papan-ringkas">
      <div><b><?= ($hitungPapan['Diterima'] ?? 0) + $menungguPeriksa ?></b><span>baru masuk</span></div>
      <div><b><?= $hitungPapan['Diproses'] ?? 0 ?></b><span>sedang diproses</span></div>
      <div><b><?= $hitungPapan['Selesai'] ?? 0 ?></b><span>selesai</span></div>
      <div><b><?= $rataHari !== null ? $rataHari . ' hari' : '-' ?></b><span>rata-rata sampai selesai</span></div>
      <?php $indeksAdu = survei_ringkas('aspirasi'); if ($indeksAdu['n']): ?><div><b><?= str_replace('.', ',', (string) $indeksAdu['rata']) ?> / 5</b><span>kepuasan pelapor (<?= $indeksAdu['n'] ?> penilaian)</span></div><?php endif; ?>
    </div>
    <?php if ($menungguPeriksa): ?><p class="small muted" style="margin:0 0 14px"><?= $menungguPeriksa ?> laporan baru sedang diperiksa petugas sebelum tampil di papan.</p><?php endif; ?>

    <nav class="chips" aria-label="Saring status">
      <a class="chip <?= $papanStatus === '' ? 'on' : '' ?>" href="<?= e($urlPapan(['papan' => '', 'hal' => 1])) ?>">Semua</a>
      <?php foreach (['Diterima', 'Diproses', 'Selesai'] as $s): ?>
        <a class="chip <?= $papanStatus === $s ? 'on' : '' ?>" href="<?= e($urlPapan(['papan' => $s, 'hal' => 1])) ?>"><?= $s ?></a>
      <?php endforeach; ?>
    </nav>
    <form method="get" action="/data-desa#papan" class="papan-saring"><input type="hidden" name="grup" value="Aspirasi">
      <?php if ($papanStatus): ?><input type="hidden" name="papan" value="<?= e($papanStatus) ?>"><?php endif; ?>
      <label for="papan-kat">Kategori</label>
      <select id="papan-kat" name="kat" onchange="this.form.submit()">
        <option value="">Semua kategori</option>
        <?php foreach ($kategoriAspirasi as $k): ?><option <?= $papanKat === $k ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach; ?>
      </select>
      <noscript><button class="btn btn-ghost btn-sm" type="submit">Terapkan</button></noscript>
    </form>

    <?php if (!$papan): ?>
      <div class="panel muted">Belum ada laporan <?= $papanStatus ? 'berstatus ' . e($papanStatus) : '' ?><?= $papanKat ? ' untuk kategori ' . e($papanKat) : '' ?>.</div>
    <?php endif; ?>
    <div class="papan-grid">
      <?php foreach ($papan as $a):
        $tahapP = $a['status'] === 'Ditolak' ? ['Diterima', 'Ditolak'] : ['Diterima', 'Diproses', 'Selesai'];
        $posP = (int) array_search($a['status'], $tahapP, true); ?>
        <article class="papan-kartu" id="adu-<?= (int) $a['id'] ?>">
          <div class="judul-status">
            <span class="tag"><?= e($a['kategori']) ?></span>
            <span class="status st-<?= e(['Diterima' => 'Menunggu', 'Diproses' => 'Dikonfirmasi', 'Selesai' => 'Selesai', 'Ditolak' => 'Dibatalkan'][$a['status']] ?? 'Menunggu') ?>"><?= e($a['status']) ?></span>
          </div>
          <p class="small muted" style="margin:8px 0 0"><?= $a['lokasi'] ? e($a['lokasi']) . ', ' : '' ?>dilaporkan <?= tgl(substr((string) $a['dibuat_pada'], 0, 10)) ?></p>
          <p class="papan-isi"><?= e(mb_strimwidth($a['isi'], 0, 220, '...')) ?></p>
          <?php if (!empty($fotoPapan[$a['id']])): ?>
            <div class="foto-adu"><?php foreach ($fotoPapan[$a['id']] as $fid): ?><a href="/foto-aspirasi?id=<?= $fid ?>" target="_blank"><img src="/foto-aspirasi?id=<?= $fid ?>" alt="Foto laporan <?= e($a['kategori']) ?>" loading="lazy" width="96" height="72"></a><?php endforeach; ?></div>
          <?php endif; ?>
          <ol class="steps steps-kecil" aria-label="Tahap tindak lanjut">
            <?php foreach ($tahapP as $i => $tp): ?><li class="<?= $i <= $posP ? 'done' : '' ?> <?= $tp === 'Ditolak' ? 'bad' : '' ?>"><?= $tp ?></li><?php endforeach; ?>
          </ol>
          <?php if ($a['tanggapan']): ?>
            <div class="tanggapan"><b>Tanggapan petugas<?= $a['diperbarui_pada'] ? ', ' . tgl(substr((string) $a['diperbarui_pada'], 0, 10)) : '' ?></b><p><?= nl2br(e($a['tanggapan'])) ?></p></div>
          <?php endif; ?>
          <form method="post" action="<?= e($urlPapan(['hal' => $papanHal])) ?>" class="dukung">
            <input type="hidden" name="aksi" value="dukung"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
            <div class="hp" aria-hidden="true"><label>Jangan diisi<input name="website" tabindex="-1" autocomplete="off"></label></div>
            <?php if ($a['status'] === 'Selesai'): ?>
              <?php if ((int) $a['dukungan']): ?><span class="small muted"><?= (int) $a['dukungan'] ?> warga ikut mengalami masalah ini</span><?php endif; ?>
            <?php else: ?>
              <button type="submit" class="btn btn-ghost btn-sm" aria-describedby="dk-<?= (int) $a['id'] ?>">Saya juga mengalami</button>
              <span class="small muted" id="dk-<?= (int) $a['id'] ?>"><?= (int) $a['dukungan'] ? (int) $a['dukungan'] . ' warga ikut mengalami' : 'Belum ada yang ikut mendukung' ?><?= $didukung === (int) $a['id'] ? '. Terima kasih, dukunganmu tercatat.' : '' ?></span>
            <?php endif; ?>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
    <?php $jmlHal = (int) ceil($papanTotal / $perHal); if ($jmlHal > 1): ?>
      <nav class="halaman" aria-label="Halaman papan aspirasi">
        <?php if ($papanHal > 1): ?><a class="btn btn-ghost btn-sm" href="<?= e($urlPapan(['hal' => $papanHal - 1])) ?>">Sebelumnya</a><?php endif; ?>
        <span class="small">Halaman <?= $papanHal ?> dari <?= $jmlHal ?></span>
        <?php if ($papanHal < $jmlHal): ?><a class="btn btn-ghost btn-sm" href="<?= e($urlPapan(['hal' => $papanHal + 1])) ?>">Berikutnya</a><?php endif; ?>
      </nav>
    <?php endif; ?>
  </section>
  <?php endif; ?>
</div>

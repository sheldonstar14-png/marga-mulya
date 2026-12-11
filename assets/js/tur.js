// 13: Tur panduan untuk pengunjung pertama dan animasi halus saat digulir.
// Isi tur diambil dari CMS (Pengaturan > Tampilan website > Isi tur). Tidak memakai library luar.
(function () {
  const simpan = {
    ambil(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    taruh(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  };
  const kurangiGerak = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---------- Scroll reveal: gambar dan teks muncul bertahap (fade-up) saat masuk layar ----------
  // Intersection Observer bawaan browser, tanpa library. Bisa dimatikan di CMS (Pengaturan > Tampilan website).
  if (document.body.classList.contains('boleh-animasi') && !kurangiGerak && 'IntersectionObserver' in window) {
    const pilih = [
      'main .page-title > *', 'main .hero-teks > *', 'main h2', 'main .sec-head', 'main .kepala',
      'main .tiles > a', 'main .kartu-a', 'main .u-kartu', 'main .w-kartu', 'main .eko-kartu', 'main .angka-desa > div',
      'main .panel', 'main .card', 'main .perangkat-kartu', 'main .linimasa li', 'main .galeri-grid > *', 'main figure', 'main .stat'
    ].join(',');
    const target = Array.from(document.querySelectorAll(pilih)).filter(el => !el.closest('.siap-muncul') && !el.closest('dialog,[role=dialog],.asisten-panel'));
    const io = new IntersectionObserver(es => {
      es.filter(en => en.isIntersecting).forEach((en, n) => {
        // Elemen yang masuk layar bersamaan diberi jeda bergiliran
        en.target.style.transitionDelay = Math.min(n, 6) * 80 + 'ms';
        en.target.classList.add('muncul');
        const el = en.target; setTimeout(() => { el.style.transitionDelay = ''; }, 1300);
        io.unobserve(en.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    target.forEach(el => {
      el.classList.add('siap-muncul');
      if (el.matches('img, figure, .kartu-a, .u-kartu, .w-kartu, .card, .perangkat-kartu')) el.classList.add('muncul-zoom');
      io.observe(el);
    });
    // Pengaman: kalau ada yang belum muncul (misalnya dicetak atau dilompati), tampilkan semua
    addEventListener('beforeprint', () => target.forEach(el => el.classList.add('muncul')));
    setTimeout(() => target.forEach(el => { if (el.getBoundingClientRect().top < innerHeight) el.classList.add('muncul'); }), 2500);
  }

  // ---------- Tur panduan ----------
  const langkah = window.turDesa || [];
  const tombolUlang = document.getElementById('turUlang');
  if (!langkah.length) { if (tombolUlang) tombolUlang.hidden = true; return; }
  const sasaran = ['[data-tur="1"], main h1', '#nav', '.top-cta', '[data-tur="4"], .tiles, .tab-info', '#asistenBtn'];

  function terlihat(el) { if (!el) return false; const r = el.getBoundingClientRect(); return r.width > 0 && r.height > 0; }
  function cari(i) {
    for (const sel of sasaran[i].split(',')) { const el = document.querySelector(sel.trim()); if (terlihat(el)) return el; }
    return null;
  }

  let lapis, kotak, sorot, i = 0, daftar = [];
  function tutup(selesai) {
    if (lapis) lapis.remove(); if (sorot) sorot.remove(); if (kotak) kotak.remove();
    lapis = kotak = sorot = null;
    simpan.taruh('mm-tur-selesai', '1');
    document.removeEventListener('keydown', tombol);
    if (selesai && tombolUlang) tombolUlang.focus();
  }
  function tombol(e) { if (e.key === 'Escape') tutup(true); }
  function tampil() {
    const [judul, isi, el] = daftar[i];
    if (el) el.scrollIntoView({ block: 'center', behavior: kurangiGerak ? 'auto' : 'smooth' });
    setTimeout(() => {
      const r = el ? el.getBoundingClientRect() : null;
      if (r) Object.assign(sorot.style, { display: 'block', top: (r.top - 6) + 'px', left: (r.left - 6) + 'px', width: (r.width + 12) + 'px', height: (r.height + 12) + 'px' });
      else sorot.style.display = 'none';
      kotak.querySelector('h2').textContent = judul;
      kotak.querySelector('p').textContent = isi;
      kotak.querySelector('.tur-nomor').textContent = 'Langkah ' + (i + 1) + ' dari ' + daftar.length;
      kotak.querySelector('[data-k="balik"]').hidden = i === 0;
      kotak.querySelector('[data-k="lanjut"]').textContent = i === daftar.length - 1 ? 'Selesai' : 'Lanjut';
      // Kotak penjelasan di bawah atau di atas bagian yang disorot
      const lebar = Math.min(360, innerWidth - 24);
      kotak.style.width = lebar + 'px';
      let atas = r ? r.bottom + 14 : innerHeight / 2 - 90, kiri = r ? r.left : (innerWidth - lebar) / 2;
      if (r && atas + 190 > innerHeight) atas = Math.max(12, r.top - 200);
      kiri = Math.max(12, Math.min(kiri, innerWidth - lebar - 12));
      Object.assign(kotak.style, { top: atas + 'px', left: kiri + 'px' });
      kotak.querySelector('[data-k="lanjut"]').focus();
    }, el ? 350 : 0);
  }
  function mulai() {
    daftar = langkah.map(([j, t], n) => [j, t, n < sasaran.length ? cari(n) : null]).filter((x, n) => n === 0 || x[2]);
    if (!daftar.length) return;
    i = 0;
    lapis = document.createElement('div'); lapis.className = 'tur-lapis';
    sorot = document.createElement('div'); sorot.className = 'tur-sorot';
    kotak = document.createElement('div'); kotak.className = 'tur-kotak'; kotak.setAttribute('role', 'dialog'); kotak.setAttribute('aria-modal', 'true'); kotak.setAttribute('aria-labelledby', 'turJudul');
    kotak.innerHTML = '<small class="tur-nomor"></small><h2 id="turJudul"></h2><p></p><div class="tur-aksi"><button type="button" class="tur-lewati" data-k="lewati">Lewati tur</button><span><button type="button" class="btn btn-ghost btn-sm" data-k="balik">Kembali</button> <button type="button" class="btn btn-main btn-sm" data-k="lanjut">Lanjut</button></span></div>';
    document.body.append(lapis, sorot, kotak);
    kotak.addEventListener('click', e => {
      const k = e.target.closest('button') && e.target.closest('button').dataset.k;
      if (k === 'lewati') tutup(true);
      if (k === 'balik' && i > 0) { i--; tampil(); }
      if (k === 'lanjut') { if (i < daftar.length - 1) { i++; tampil(); } else tutup(true); }
    });
    lapis.addEventListener('click', () => tutup(true));
    document.addEventListener('keydown', tombol);
    tampil();
  }
  if (tombolUlang) tombolUlang.addEventListener('click', mulai);
  // Muncul sekali saja untuk pengunjung pertama di beranda
  if (location.pathname === '/' && !simpan.ambil('mm-tur-selesai') && !/[?&]tur=0/.test(location.search)) setTimeout(mulai, 900);
})();

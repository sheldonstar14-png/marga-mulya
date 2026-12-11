// 13: Animasi halus saat digulir (scroll reveal). Tur panduan dihapus (13b).
(function () {
  const kurangiGerak = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ---------- Scroll reveal: gambar dan teks muncul bertahap (fade-up) saat masuk layar ----------
  // Intersection Observer bawaan browser, tanpa library. Bisa dimatikan di CMS (Pengaturan > Tampilan website).
  if (document.body.classList.contains('boleh-animasi') && !kurangiGerak && 'IntersectionObserver' in window) {
    const pilih = [
      'main .page-title > *', 'main .hero-teks > *', 'main h2', 'main .sec-head', 'main .kepala',
      'main .tiles > a', 'main .kartu-a', 'main .u-kartu', 'main .w-kartu', 'main .eko-kartu', 'main .angka-desa > div',
      'main .panel', 'main .card', 'main .perangkat-kartu', 'main .linimasa li', 'main .galeri-grid > *', 'main figure', 'main .stat',
      'main .budaya-kartu', 'main .etik-kartu', 'main .lembaga-kartu', 'main .lembaga-grup', 'main .darurat-kartu', 'main .darurat-item', 'main .papan-kartu', 'main .posyandu-baris', 'main .prinsip', 'main .du-ulasan-grid > *'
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
      if (el.matches('img, figure, .kartu-a, .u-kartu, .w-kartu, .card, .perangkat-kartu, .budaya-kartu, .lembaga-kartu, .etik-kartu')) el.classList.add('muncul-zoom');
      io.observe(el);
    });
    // Pengaman: kalau ada yang belum muncul (misalnya dicetak atau dilompati), tampilkan semua
    addEventListener('beforeprint', () => target.forEach(el => el.classList.add('muncul')));
    setTimeout(() => target.forEach(el => { if (el.getBoundingClientRect().top < innerHeight) el.classList.add('muncul'); }), 2500);
  }

})();

// 13b: di HP, tombol "Tanya asisten" disembunyikan sementara saat menggulir ke bawah supaya tidak menutupi tulisan
(function () {
  const btn = document.getElementById('asistenBtn'); if (!btn) return;
  let akhir = scrollY, jalan = false;
  addEventListener('scroll', () => {
    if (jalan) return; jalan = true;
    requestAnimationFrame(() => {
      const turun = scrollY > akhir + 6, naik = scrollY < akhir - 6;
      if (innerWidth <= 760 && btn.getAttribute('aria-expanded') !== 'true') {
        if (turun && scrollY > 200) btn.classList.add('asisten-sembunyi');
        else if (naik) btn.classList.remove('asisten-sembunyi');
      }
      akhir = scrollY; jalan = false;
    });
  }, { passive: true });
})();

// 13b: angka dan statistik baru "hidup" saat digulir ke layar:
// batang terisi dari nol dan angka berhitung naik sampai nilai aslinya.
(function () {
  if (!document.body.classList.contains('boleh-animasi') || !('IntersectionObserver' in window)) return;
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  // Batang statistik
  const batang = Array.from(document.querySelectorAll('main .bars .bar-fill, main .anggaran-row .bar-fill, main .progres-isi, main .bars [style*="width"]'))
    .filter((el, i, a) => !el.classList.contains('siap-bar') && /width\s*:/.test(el.getAttribute('style') || '') && a.indexOf(el) === i);
  batang.forEach(el => { el.dataset.lebar = el.style.width; el.style.width = '0'; el.classList.add('bar-tumbuh'); });

  // Angka besar dan angka di samping batang
  const pola = /\d{1,3}(?:\.\d{3})+(?:,\d+)?|\d+(?:,\d+)?/;
  const angka = Array.from(document.querySelectorAll('main .bars .bar-row > b, main .angka-desa b, main .stat b, main .stat-row b, main .anggaran-atas b, main .ringkas-angka b, main .papan-ringkas b'))
    .filter(el => el.children.length === 0 && pola.test(el.textContent));
  angka.forEach(el => { el.dataset.asli = el.textContent; });

  function hitung(el) {
    const asli = el.dataset.asli, m = asli.match(pola); if (!m) return;
    const teks = m[0], desimal = (teks.split(',')[1] || '').length;
    const nilai = parseFloat(teks.replace(/\./g, '').replace(',', '.'));
    if (!isFinite(nilai) || nilai === 0) return;
    const pakaiTitik = teks.includes('.') || nilai >= 1000;
    const tulis = v => {
      const s = pakaiTitik ? v.toLocaleString('id-ID', { minimumFractionDigits: desimal, maximumFractionDigits: desimal })
                           : v.toFixed(desimal).replace('.', ',');
      return asli.slice(0, m.index) + s + asli.slice(m.index + teks.length);
    };
    const lama = 1100, mulai = performance.now();
    (function langkah(t) {
      const p = Math.min(1, (t - mulai) / lama), e = 1 - Math.pow(1 - p, 3);
      el.textContent = p < 1 ? tulis(nilai * e) : asli;
      if (p < 1) requestAnimationFrame(langkah);
    })(mulai);
  }

  // Satu pengamat per panel, supaya batang dan angka di panel yang sama bergerak bersamaan
  const wadah = new Set([...batang, ...angka].map(el => el.closest('.panel, .angka-desa, .stat-row, .card, section') || el));
  const io = new IntersectionObserver(es => es.forEach(en => {
    if (!en.isIntersecting) return;
    io.unobserve(en.target);
    en.target.querySelectorAll('.bar-tumbuh').forEach((el, i) => setTimeout(() => { el.style.width = el.dataset.lebar; }, 120 + i * 60));
    en.target.querySelectorAll('[data-asli]').forEach(hitung);
    if (en.target.matches('[data-asli]')) hitung(en.target);
  }), { threshold: 0.25 });
  wadah.forEach(w => io.observe(w));
})();

// 13e: deskripsi kartu maksimal 2 baris dengan "...". Tekan kartu atau "Selengkapnya" untuk membaca utuh.
// Kartu yang berupa tautan (wisata, berita, produk) cukup dipotong; isi lengkapnya ada di halaman detail.
(function () {
  const bisaBuka = 'main .budaya-isi > p:last-of-type, main .card-body > p.small:not(.umkm-pemilik):not(.berita-meta), main .agd-teks, main .papan-isi, main .lg-item > p, main .etik-kartu p, main .du-ulasan-grid blockquote';
  const potongSaja = 'main .w-isi > span:not(.chip-kecil):not(.w-harga), main .eko-kartu > span, main .kartu-isi b';
  document.querySelectorAll(potongSaja).forEach(el => el.classList.add('klem-2'));
  document.querySelectorAll(bisaBuka).forEach(el => {
    if (el.closest('a')) { el.classList.add('klem-2'); return; }
    el.classList.add('klem-2');
    requestAnimationFrame(() => {
      if (el.scrollHeight <= el.clientHeight + 2) { el.classList.remove('klem-2'); return; } // sudah pendek
      const t = document.createElement('button');
      t.type = 'button'; t.className = 'klem-tombol'; t.textContent = 'Selengkapnya'; t.setAttribute('aria-expanded', 'false');
      const ubah = () => { const buka = el.classList.toggle('klem-buka'); t.textContent = buka ? 'Tutup' : 'Selengkapnya'; t.setAttribute('aria-expanded', String(buka)); };
      t.addEventListener('click', e => { e.stopPropagation(); ubah(); });
      el.addEventListener('click', ubah); el.style.cursor = 'pointer';
      el.after(t);
    });
  });
})();

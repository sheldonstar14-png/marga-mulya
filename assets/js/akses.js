// =========================================================
// Pintasan di HP (12x): panduan menambahkan pintasan website ke layar utama HP.
// Bukan aplikasi dan tidak menyimpan halaman untuk dibuka tanpa sinyal (fitur offline dihapus di 12x).
// Form tetap tidak dikirim saat sinyal hilang, supaya isian tidak hilang.
// Aksesibilitas bawaan di semua halaman: huruf 18px, kontras AA, area sentuh 48px,
// dan ramah pembaca layar HP (TalkBack/VoiceOver).
// =========================================================
(function () {
  const tombolPasang = document.getElementById('pasangBtn');
  const dialog = document.getElementById('pasangDialog');
  const iOS = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

  if (tombolPasang) tombolPasang.addEventListener('click', () => {
    // Tampilkan langkah membuat pintasan sesuai jenis HP
    if (!dialog || !dialog.showModal) return;
    dialog.querySelector('.pasang-ios').hidden = !iOS;
    dialog.querySelector('.pasang-lain').hidden = iOS;
    dialog.showModal();
  });

  // Fitur offline lama dihapus: lepas service worker dan salinan halaman yang pernah tersimpan di HP pengunjung
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.getRegistrations().then(rs => rs.forEach(r => r.unregister())).catch(() => {});
  }
  if (window.caches && caches.keys) caches.keys().then(ks => ks.forEach(k => caches.delete(k))).catch(() => {});

  // Form tidak dikirim saat sinyal hilang (isian tetap di layar)
  document.addEventListener('submit', e => {
    const f = e.target;
    if (navigator.onLine || (f.method || '').toLowerCase() === 'get' && f.closest('#cariForm')) return;
    e.preventDefault();
    let pesan = f.querySelector('.pesan-offline');
    if (!pesan) {
      pesan = document.createElement('div'); pesan.className = 'alert alert-err pesan-offline'; pesan.setAttribute('role', 'alert');
      f.prepend(pesan);
    }
    pesan.textContent = 'Sinyal sedang tidak ada, jadi isian belum terkirim. Isian Anda tetap di layar. Tekan tombol kirim lagi setelah sinyal kembali.';
    pesan.scrollIntoView({ block: 'center' });
  }, true);
})();

// 12z: tautan #privasi langsung membuka bagian privasi yang dilipat
(function () {
  const buka = () => {
    if (!location.hash) return;
    const t = document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (!t) return;
    const d = t.matches('details') ? t : (t.querySelector(':scope > .wrap > details') || t.closest('details'));
    if (d) d.open = true;
  };
  buka(); window.addEventListener('hashchange', buka);
})();

// 13: tinggi header untuk sub-menu yang lekat di bawahnya
(function () {
  const top = document.querySelector('.top'); if (!top) return;
  const ukur = () => document.documentElement.style.setProperty('--tinggi-header', top.offsetHeight + 'px');
  ukur(); addEventListener('resize', ukur);
})();

// 13g: pengaturan tampilan untuk lansia dan warga dengan penglihatan terbatas:
// ukuran teks (A-, A, A+, A++) dan kontras tinggi. Pilihan disimpan di perangkat pengunjung.
(function () {
  const root = document.documentElement, btn = document.getElementById('aksesibelBtn'), panel = document.getElementById('aksesibelPanel');
  if (!btn || !panel) return;
  const simpan = (k, v) => { try { localStorage.setItem(k, v); } catch (e) {} };
  const kontras = document.getElementById('apKontras');
  const tandai = () => {
    const t = root.getAttribute('data-teks') || '0';
    panel.querySelectorAll('[data-teks]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.teks === t)));
    kontras.checked = root.classList.contains('kontras-tinggi');
  };
  const buka = v => { panel.hidden = !v; btn.setAttribute('aria-expanded', String(v)); if (v) tandai(); };
  btn.addEventListener('click', () => buka(panel.hidden));
  panel.querySelectorAll('[data-teks]').forEach(b => b.addEventListener('click', () => {
    if (b.dataset.teks === '0') root.removeAttribute('data-teks'); else root.setAttribute('data-teks', b.dataset.teks);
    simpan('mm-teks', b.dataset.teks); tandai();
  }));
  kontras.addEventListener('change', () => { root.classList.toggle('kontras-tinggi', kontras.checked); simpan('mm-kontras', kontras.checked ? '1' : '0'); });
  document.getElementById('apUlang').addEventListener('click', () => {
    root.removeAttribute('data-teks'); root.classList.remove('kontras-tinggi'); simpan('mm-teks', '0'); simpan('mm-kontras', '0'); tandai();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !panel.hidden) { buka(false); btn.focus(); } });
  document.addEventListener('click', e => { if (!panel.hidden && !e.target.closest('#aksesibel')) buka(false); });
})();

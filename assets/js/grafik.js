// 13: Grafik Data desa, Anggaran, dan Pembangunan (Chart.js, library gratis).
// Datanya dari database (CMS). Kalau Chart.js gagal dimuat, daftar angka biasa tetap tampil.
(function () {
  if (!window.Chart) return;
  const css = getComputedStyle(document.documentElement);
  const utama = css.getPropertyValue('--leaf-d').trim() || '#0B3C5D';
  const kedua = '#7FB8C9';
  const tinta = css.getPropertyValue('--ink').trim() || '#0E1B24';
  const angka = (v, s) => s === 'Rp'
    ? 'Rp' + (v >= 1e9 ? (v / 1e9).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' M' : v >= 1e6 ? (v / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' jt' : v.toLocaleString('id-ID'))
    : v.toLocaleString('id-ID') + (s === '%' ? '%' : s ? ' ' + s : '');
  Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
  Chart.defaults.font.size = 14;
  Chart.defaults.color = tinta;
  const kurangiGerak = matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 13b: grafik baru digambar (beranimasi) saat masuk layar
  function gambar(kanvas) {
    let d; try { d = JSON.parse(kanvas.dataset.grafik); } catch (e) { return; }
    const banyak = d.seri.length > 1;
    new Chart(kanvas, {
      type: 'bar',
      data: {
        labels: d.label,
        datasets: d.seri.map((s, i) => ({ label: s.nama, data: s.data, backgroundColor: i === 0 ? utama : kedua, borderRadius: 4, borderSkipped: 'start', maxBarThickness: 26, categoryPercentage: banyak ? 0.75 : 0.7 }))
      },
      options: {
        indexAxis: d.mendatar ? 'y' : 'x',
        responsive: true, maintainAspectRatio: false, animation: kurangiGerak ? false : { duration: 1200, easing: 'easeOutCubic', delay: c => c.type === 'data' ? c.dataIndex * 70 : 0 },
        plugins: {
          legend: { display: banyak, position: 'top', align: 'start', labels: { boxWidth: 14, boxHeight: 14 } },
          tooltip: { callbacks: { label: c => (banyak ? c.dataset.label + ': ' : '') + angka(c.parsed[d.mendatar ? 'x' : 'y'], d.satuan) } }
        },
        scales: {
          [d.mendatar ? 'x' : 'y']: { beginAtZero: true, max: d.maks || undefined, grid: { color: 'rgba(14,27,36,.08)' }, border: { display: false }, ticks: { callback: v => angka(v, d.satuan), maxTicksLimit: 5 } },
          [d.mendatar ? 'y' : 'x']: { grid: { display: false }, border: { display: false }, ticks: { autoSkip: false } }
        }
      }
    });
  }
  const semua = document.querySelectorAll('canvas[data-grafik]');
  semua.forEach(kanvas => {
    // Daftar angka di panel yang sama menjadi tampilan cadangan (bisa dibuka)
    const panel = kanvas.closest('.panel');
    const daftar = panel && panel.querySelector('.bars-cadangan');
    if (daftar) {
      daftar.hidden = true;
      const t = document.createElement('button');
      t.type = 'button'; t.className = 'tombol-daftar'; t.textContent = 'Lihat angka lengkap';
      t.setAttribute('aria-expanded', 'false');
      t.addEventListener('click', () => { daftar.hidden = !daftar.hidden; t.setAttribute('aria-expanded', String(!daftar.hidden)); t.textContent = daftar.hidden ? 'Lihat angka lengkap' : 'Sembunyikan angka'; });
      daftar.before(t);
    }
  });
  if (!('IntersectionObserver' in window) || kurangiGerak) { semua.forEach(gambar); return; }
  const io = new IntersectionObserver(es => es.forEach(en => { if (en.isIntersecting) { io.unobserve(en.target); gambar(en.target); } }), { threshold: 0.3 });
  semua.forEach(k => io.observe(k));
})();

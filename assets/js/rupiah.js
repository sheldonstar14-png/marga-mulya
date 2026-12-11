// 13: Format rupiah otomatis saat mengetik (15000 -> 15.000). Titik dibuang lagi sebelum dikirim.
(function () {
  const sel = 'input[name="harga"], input[name="anggaran"], input[name="realisasi"], input[data-rupiah]';
  const format = v => { const d = String(v).replace(/\D/g, '').replace(/^0+(?=\d)/, ''); return d ? Number(d).toLocaleString('id-ID') : ''; };
  document.querySelectorAll(sel).forEach(inp => {
    inp.type = 'text'; inp.inputMode = 'numeric'; inp.autocomplete = 'off';
    inp.removeAttribute('min'); inp.removeAttribute('max'); inp.removeAttribute('step');
    if (!inp.parentElement.classList.contains('isi-rupiah')) {
      const w = document.createElement('span'); w.className = 'isi-rupiah'; inp.before(w); w.append(inp);
    }
    inp.value = format(inp.value);
    inp.addEventListener('input', () => {
      const dariKanan = inp.value.length - inp.selectionStart;
      inp.value = format(inp.value);
      const pos = Math.max(0, inp.value.length - dariKanan); inp.setSelectionRange(pos, pos);
    });
    inp.form && inp.form.addEventListener('submit', () => { inp.value = inp.value.replace(/\./g, ''); });
  });
})();

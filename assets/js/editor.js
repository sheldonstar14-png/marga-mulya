// 13: Editor artikel sederhana untuk CMS (tanpa library luar).
// Petugas cukup menekan tombol Tebal, Miring, Subjudul, Daftar, atau Tautan; tidak perlu paham kode apa pun.
// Isi disimpan ke textarea aslinya sebagai HTML sederhana, lalu dibersihkan lagi di server sebelum tampil.
(function () {
  document.querySelectorAll('textarea[data-editor]').forEach(ta => {
    const awal = ta.value.trim();
    const jadiHtml = t => /<(p|ul|ol|h3|b|strong|i|em|a|br)\b/i.test(t) ? t
      : t.split(/\n\s*\n/).filter(p => p.trim()).map(p => '<p>' + p.trim().replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/\n/g, '<br>') + '</p>').join('');
    const bungkus = document.createElement('div'); bungkus.className = 'editor-kaya';
    const alat = document.createElement('div'); alat.className = 'editor-alat'; alat.setAttribute('role', 'toolbar'); alat.setAttribute('aria-label', 'Format tulisan');
    const tombol = [
      ['bold', '<b>B</b>', 'Tebal'], ['italic', '<i>I</i>', 'Miring'], ['h3', 'Subjudul', 'Subjudul'],
      ['insertUnorderedList', '&bull; Daftar', 'Daftar berpoin'], ['insertOrderedList', '1. Daftar', 'Daftar bernomor'],
      ['link', 'Tautan', 'Sisipkan tautan'], ['removeFormat', 'Hapus format', 'Hapus format']
    ];
    tombol.forEach(([cmd, label, judul]) => {
      const b = document.createElement('button'); b.type = 'button'; b.innerHTML = label; b.title = judul; b.setAttribute('aria-label', judul);
      b.addEventListener('mousedown', e => e.preventDefault());
      b.addEventListener('click', () => {
        isi.focus();
        if (cmd === 'h3') document.execCommand('formatBlock', false, document.queryCommandValue('formatBlock').toLowerCase() === 'h3' ? 'p' : 'h3');
        else if (cmd === 'link') { const url = prompt('Alamat tautan (diawali https://)', 'https://'); if (url && /^https?:\/\//.test(url)) document.execCommand('createLink', false, url); }
        else document.execCommand(cmd, false, null);
        simpan();
      });
      alat.appendChild(b);
    });
    const isi = document.createElement('div');
    isi.className = 'editor-isi'; isi.contentEditable = 'true'; isi.setAttribute('role', 'textbox'); isi.setAttribute('aria-multiline', 'true');
    const label = document.querySelector('label[for="' + ta.id + '"]'); if (label) { isi.setAttribute('aria-label', label.textContent); label.addEventListener('click', () => isi.focus()); }
    isi.innerHTML = jadiHtml(awal) || '<p><br></p>';
    try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) {}
    const simpan = () => { ta.value = isi.innerText.trim() ? isi.innerHTML : ''; };
    isi.addEventListener('input', simpan);
    // Tempel dari Word atau web: ambil teks saja supaya format aneh tidak ikut
    isi.addEventListener('paste', e => { e.preventDefault(); document.execCommand('insertText', false, (e.clipboardData || window.clipboardData).getData('text/plain')); });
    ta.hidden = true; ta.removeAttribute('required');
    ta.after(bungkus); bungkus.append(alat, isi);
    const petunjuk = document.createElement('p'); petunjuk.className = 'hint'; petunjuk.textContent = 'Tekan Enter untuk paragraf baru. Paragraf pertama tampil sebagai ringkasan, sisanya muncul setelah pembaca menekan "Baca selengkapnya".';
    bungkus.after(petunjuk);
    ta.form && ta.form.addEventListener('submit', simpan);
  });
})();

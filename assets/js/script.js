// Singkatan untuk mengambil elemen: $('#id') satu elemen, $$('.kelas') banyak elemen
const $  = (s, p = document) => p.querySelector(s);
const $$ = (s, p = document) => [...p.querySelectorAll(s)];

/* ===== Pencarian: modal + hasil langsung ===== */
const modal = $('#modalCari'), input = $('#inputCari'), hasil = $('#hasilCari');
if (modal) {
    const buka  = () => { modal.classList.add('buka'); input.focus(); };
    const tutup = () => modal.classList.remove('buka');

    // Tombol Cari membuka jendela, klik area gelap / tekan Esc menutupnya, tekan "/" membuka cepat
    $('#btnCari').onclick   = buka;
    $('#tutupCari').onclick = tutup;
    modal.onclick = e => { if (e.target === modal) tutup(); };
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') tutup();
        if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName)) { e.preventDefault(); buka(); }
    });

    // Tunggu 150 ms setelah selesai mengetik, baru minta hasil ke cari_live.php (biar tidak boros)
    let timer;
    input.oninput = () => {
        clearTimeout(timer);
        const q = input.value.trim();
        if (!q) return (hasil.innerHTML = '');
        timer = setTimeout(async () => {
            hasil.innerHTML = await (await fetch('cari_live.php?q=' + encodeURIComponent(q))).text();
        }, 150);
    };
}

/* ===== Tombol geser baris provider ===== */
$$('[data-geser]').forEach(b => b.onclick = () => $('#' + b.dataset.geser).scrollBy({ left: 300, behavior: 'smooth' }));

/* ===== Konfirmasi sebelum hapus ===== */
$$('form[data-konfirm]').forEach(f => f.onsubmit = e => confirm(f.dataset.konfirm) || e.preventDefault());

/* ===== Halaman login: tab Masuk / Daftar ===== */
$$('[data-tab]').forEach(b => b.onclick = () => {
    $$('[data-tab]').forEach(x => x.classList.toggle('aktif', x === b));
    $$('.form-auth').forEach(f => f.classList.toggle('aktif', f.id === 'form-' + b.dataset.tab));
});

/* ===== Lihat / sembunyikan password ===== */
$$('[data-lihat]').forEach(b => b.onclick = () => {
    const i = $('#' + b.dataset.lihat);
    i.type = i.type === 'password' ? 'text' : 'password';
});

/* ===== Form judul: kategori maksimal 2 (centang ke-3 otomatis dibatalkan) ===== */
$$('.pil input').forEach(c => c.onchange = () => {
    if ($$('.pil input:checked').length > 2) c.checked = false;
});

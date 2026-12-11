// Konfirmasi sebelum hapus: <form data-confirm="Yakin?">
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
    }
});

// Laporan: tombol "Cetak / Simpan PDF" membuka dialog cetak browser.
if (document.querySelector('[data-autoprint]')) {
    window.addEventListener('load', () => window.print());
}

// Tutup menu ☰ saat mengetuk di luar menu.
document.addEventListener('click', (event) => {
    const menu = document.querySelector('details.menu[open]');
    if (menu && !menu.contains(event.target)) menu.removeAttribute('open');
});

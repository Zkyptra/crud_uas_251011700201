/* LibraryHub - interaksi halaman publik (tanpa library tambahan) */
(function () {
    'use strict';

    // Pembantu: querySelectorAll -> array biasa (aman di browser lama)
    function semua(selektor) { return Array.prototype.slice.call(document.querySelectorAll(selektor)); }

    // Kelas "js" hanya menyembunyikan elemen .muncul sementara; jika skrip gagal, konten tetap tampil.
    document.documentElement.classList.add('js');
    window.addEventListener('error', function () { document.documentElement.classList.remove('js'); });

    // Bayangan navbar saat halaman di-scroll
    var nav = document.querySelector('.lh-nav');
    function cekScroll() { if (nav) nav.classList.toggle('sudah-scroll', window.scrollY > 10); }
    window.addEventListener('scroll', cekScroll, { passive: true });
    cekScroll();

    // Menu HP otomatis menutup setelah link diklik
    semua('.lh-nav .navbar-collapse a.nav-link').forEach(function (a) {
        a.addEventListener('click', function () {
            var panel = document.getElementById('menuUtama');
            if (panel && panel.classList.contains('show') && window.bootstrap) {
                window.bootstrap.Collapse.getOrCreateInstance(panel).hide();
            }
        });
    });

    // Elemen muncul halus saat terlihat
    var elemen = semua('.muncul');
    if ('IntersectionObserver' in window) {
        var pengamat = new IntersectionObserver(function (daftar) {
            daftar.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('tampil'); pengamat.unobserve(e.target); }
            });
        }, { threshold: 0.12 });
        elemen.forEach(function (el) { pengamat.observe(el); });
    } else {
        elemen.forEach(function (el) { el.classList.add('tampil'); });
    }

    // Angka statistik berhitung naik
    semua('[data-hitung]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-hitung'), 10) || 0;
        var mulai = null;
        function langkah(t) {
            if (mulai === null) mulai = t;
            var p = Math.min((t - mulai) / 1100, 1);
            el.textContent = Math.round(target * p).toLocaleString('id-ID');
            if (p < 1) requestAnimationFrame(langkah);
        }
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { el.textContent = target.toLocaleString('id-ID'); return; }
        requestAnimationFrame(langkah);
    });

    // ----- Rak Buku: cari + filter kategori + "tampilkan lebih banyak" -----
    var rak = document.getElementById('rakBuku');
    if (!rak) return;

    var kartu = Array.prototype.slice.call(rak.querySelectorAll('[data-buku]'));
    var kolomCari = document.getElementById('cariBuku');
    var chips = semua('.kategori-chip');
    var tombolLagi = document.getElementById('lebihBanyak');
    var teksJumlah = document.getElementById('jumlahBuku');
    var kosong = document.getElementById('rakKosong');
    var BATAS = 8;
    var tampilMax = BATAS;
    var kategoriAktif = 'semua';

    function terapkan() {
        var kata = (kolomCari ? kolomCari.value : '').trim().toLowerCase();
        var cocok = kartu.filter(function (k) {
            var cocokKategori = kategoriAktif === 'semua' || k.getAttribute('data-kategori') === kategoriAktif;
            var cocokKata = !kata || k.getAttribute('data-cari').indexOf(kata) !== -1;
            return cocokKategori && cocokKata;
        });
        kartu.forEach(function (k) { k.classList.add('d-none'); });
        cocok.slice(0, tampilMax).forEach(function (k) { k.classList.remove('d-none'); });
        if (teksJumlah) teksJumlah.textContent = 'Menampilkan ' + Math.min(cocok.length, tampilMax) + ' dari ' + cocok.length + ' buku';
        if (tombolLagi) tombolLagi.classList.toggle('d-none', cocok.length <= tampilMax);
        if (kosong) kosong.style.display = cocok.length === 0 ? 'block' : 'none';
    }

    if (kolomCari) kolomCari.addEventListener('input', function () { tampilMax = BATAS; terapkan(); });
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            chips.forEach(function (c) { c.classList.remove('aktif'); });
            chip.classList.add('aktif');
            kategoriAktif = chip.getAttribute('data-kategori');
            tampilMax = BATAS;
            terapkan();
        });
    });
    if (tombolLagi) tombolLagi.addEventListener('click', function () { tampilMax += BATAS; terapkan(); });
    terapkan();
})();

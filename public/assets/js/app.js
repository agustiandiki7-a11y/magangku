/* MagangKu - JavaScript umum (dipakai bersama Bootstrap 5.3.3 bundle).

   Yang SUDAH diurus Bootstrap (tidak perlu kode di sini):
     sidebar HP (offcanvas), dropdown menu pengguna, modal buka/tutup, tombol tutup alert, menu publik (collapse).
   Yang diurus file ini:
     1. Modal "Ubah": isi form dari atribut data-action & data-values pada tombolnya
     2. Modal tambah dibuka lagi bila server menolak isian (validasi gagal)
     3. Konfirmasi sebelum aksi berbahaya   4. Field khusus role   5. Pratinjau foto sebelum disimpan
     6. Tombol cetak   7. Tampil/sembunyikan password   8. Scroll reveal */

document.addEventListener('DOMContentLoaded', function () {

    // 1. Modal "Ubah": <button data-bs-toggle="modal" data-bs-target="#modalUbah" data-action="/url" data-values='{"nama":"..."}'>
    document.addEventListener('show.bs.modal', function (e) {
        var tombol = e.relatedTarget;
        var form = e.target.querySelector('form');
        if (!tombol || !form || !tombol.hasAttribute('data-action')) return;

        form.reset();
        form.setAttribute('action', tombol.getAttribute('data-action'));

        var values = {};
        try { values = JSON.parse(tombol.getAttribute('data-values') || '{}'); } catch (err) {}
        Object.keys(values).forEach(function (name) {
            var field = form.elements[name];
            if (!field) return;
            if (field.type === 'checkbox') { field.checked = !!values[name]; }
            else { field.value = values[name] === null ? '' : values[name]; }
            field.dispatchEvent(new Event('change'));
        });

        // Foto yang sudah tersimpan ditampilkan sebagai pratinjau awal.
        var box = form.querySelector('.photo-field');
        if (box) tampilkanPratinjau(box, values.foto_url || '');
    });

    // 2. Bila ada error validasi dari server, modal tambah dibuka lagi otomatis.
    if (document.querySelector('.alert[data-validation]')) {
        document.querySelectorAll('.modal[data-open-on-error]').forEach(function (el) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        });
    }

    // 3. Konfirmasi sebelum aksi berbahaya: <form data-confirm="Yakin?">
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) e.preventDefault();
        });
    });

    // 4. Field khusus role: <div data-role-field="mahasiswa"> tampil sesuai <select data-role-select>
    document.querySelectorAll('[data-role-select]').forEach(function (sel) {
        var scope = sel.closest('form');
        function sync() {
            scope.querySelectorAll('[data-role-field]').forEach(function (box) {
                box.classList.toggle('hidden', box.getAttribute('data-role-field') !== sel.value);
            });
        }
        sel.addEventListener('change', sync);
        sync();
    });

    // 5. Pratinjau foto: kotak berkelas .photo-field berisi <img class="upload-preview">, <input type="file">, dan (opsional) <input name="hapus_foto">
    function tampilkanPratinjau(box, url) {
        var img = box.querySelector('.upload-preview');
        if (!img) return;
        if (url) { img.src = url; img.classList.add('show'); }
        else { img.removeAttribute('src'); img.classList.remove('show'); }
        var hapus = box.querySelector('input[name="hapus_foto"]');
        var wrapHapus = box.querySelector('.hapus-foto');
        if (wrapHapus) wrapHapus.classList.toggle('hidden', !url);
        if (hapus) hapus.checked = false;
    }
    document.querySelectorAll('.photo-field').forEach(function (box) {
        var file = box.querySelector('input[type="file"]');
        var hapus = box.querySelector('input[name="hapus_foto"]');
        var img = box.querySelector('.upload-preview');
        // Pada halaman biasa (bukan modal), foto tersimpan diberikan lewat data-foto.
        if (img && box.getAttribute('data-foto')) tampilkanPratinjau(box, box.getAttribute('data-foto'));
        if (file) file.addEventListener('change', function () {
            if (file.files && file.files[0]) {
                img.src = URL.createObjectURL(file.files[0]);
                img.classList.add('show');
                if (hapus) hapus.checked = false;
            }
        });
        if (hapus) hapus.addEventListener('change', function () {
            if (img) img.classList.toggle('show', !hapus.checked && !!img.getAttribute('src'));
            if (hapus.checked && file) file.value = '';
        });
    });

    // 7. Tampil/sembunyikan password: tombol mata otomatis muncul di setiap kolom password halaman login & daftar.
    document.querySelectorAll('.auth input[type="password"]').forEach(function (input) {
        var bungkus = document.createElement('span');
        bungkus.className = 'pw-wrap';
        input.parentNode.insertBefore(bungkus, input);
        bungkus.appendChild(input);
        input.style.paddingRight = '2.75rem';

        var tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'pw-toggle';
        tombol.setAttribute('aria-label', 'Tampilkan password');
        tombol.innerHTML = '<i class="bi bi-eye"></i>';
        bungkus.appendChild(tombol);

        tombol.addEventListener('click', function () {
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.firstChild.className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // 8. Scroll reveal: elemen naik pelan saat masuk layar (dimatikan bila pengguna memilih "kurangi animasi").
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var pengamat = new IntersectionObserver(function (daftar) {
            daftar.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('in'); pengamat.unobserve(e.target); }
            });
        }, { threshold: 0.08 });
        document.querySelectorAll('.page-head, .tabs, .filter-bar, main .card, main .stat, section .card').forEach(function (el) {
            if (el.closest('.modal')) return;
            el.classList.add('reveal');
            pengamat.observe(el);
        });
    }

    // 6. Tombol cetak
    document.querySelectorAll('[data-print]').forEach(function (btn) {
        btn.addEventListener('click', function () { window.print(); });
    });
});

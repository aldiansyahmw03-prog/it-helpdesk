/* Helpdesk IT Support - skrip antarmuka.
   Semua validasi penting tetap dilakukan di server; skrip ini hanya memperbaiki kenyamanan. */
(function () {
    'use strict';

    /* 1. Dialog konfirmasi untuk form dengan atribut data-confirm="pesan" */
    var modalEl = document.getElementById('confirmModal');
    if (modalEl && window.bootstrap) {
        var modal = new bootstrap.Modal(modalEl);
        var pendingForm = null;
        document.addEventListener('submit', function (ev) {
            var form = ev.target;
            if (form.matches && form.matches('form[data-confirm]') && !form.dataset.confirmed) {
                ev.preventDefault();
                pendingForm = form;
                document.getElementById('confirmMessage').textContent = form.getAttribute('data-confirm');
                modal.show();
            }
        });
        document.getElementById('confirmOk').addEventListener('click', function () {
            if (pendingForm) {
                pendingForm.dataset.confirmed = '1';
                modal.hide();
                pendingForm.submit();
            }
        });
    }

    /* 2. Tombol lihat/sembunyikan password */
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-toggle-password'));
            if (!input) { return; }
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
        });
    });

    /* 3. Lampiran: tampilkan nama file, periksa ukuran dan jenis sebelum diunggah */
    document.querySelectorAll('input[type="file"][data-max-bytes]').forEach(function (input) {
        var zone = document.querySelector('label.dropzone[for="' + input.id + '"]');
        var text = zone ? zone.querySelector('.dropzone-text') : null;
        var box = input.closest('.field-attachment') ? input.closest('.field-attachment').querySelector('.js-file-error') : null;
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            var message = '';
            if (file) {
                var max = parseInt(input.getAttribute('data-max-bytes'), 10);
                if (!/^(image\/(jpeg|png)|application\/pdf)$/.test(file.type)) {
                    message = 'Format lampiran harus JPG, PNG, atau PDF.';
                } else if (file.size > max) {
                    message = 'Ukuran lampiran melebihi ' + Math.round(max / 1048576) + ' MB.';
                }
            }
            if (message) {
                input.value = '';
                file = null;
            }
            if (zone) {
                zone.classList.toggle('is-invalid', !!message);
                zone.classList.toggle('has-file', !!file);
            }
            if (text) {
                text.textContent = file ? file.name : text.getAttribute('data-default');
            }
            if (box) {
                box.textContent = message;
                box.classList.toggle('d-block', !!message);
            }
        });
    });

    /* 3b. Menu navbar di layar kecil (halaman landing) */
    document.querySelectorAll('[data-nav-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var menu = document.getElementById('siteMenu');
            if (!menu) { return; }
            var open = menu.classList.toggle('open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    /* 3c. Filter daftar tiket: kirim otomatis saat pilihan berubah */
    document.querySelectorAll('select[data-autosubmit]').forEach(function (sel) {
        sel.addEventListener('change', function () { sel.form.submit(); });
    });

    /* 4. Cegah klik ganda pada tombol kirim (form dengan atribut data-once) */
    document.addEventListener('submit', function (ev) {
        var form = ev.target;
        if (!(form.matches && form.matches('form[data-once]')) || ev.defaultPrevented) { return; }
        var btn = form.querySelector('button[type="submit"]');
        if (btn) {
            setTimeout(function () { btn.disabled = true; btn.textContent = 'Memproses...'; }, 0);
        }
    });
})();

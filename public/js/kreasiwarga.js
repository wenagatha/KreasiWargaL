(function () {
  'use strict';

  // Tampilkan nama file terpilih pada area unggah dan beri efek saat file diseret.
  document.querySelectorAll('label.upload').forEach(function (zone) {
    var input = zone.querySelector('input[type="file"]');
    var label = zone.querySelector('[data-file-label]');
    if (!input) { return; }

    input.addEventListener('change', function () {
      if (label) {
        label.textContent = input.files.length ? input.files[0].name + ' (' + (input.files[0].size / 1048576).toFixed(1).replace('.', ',') + ' MB)' : '';
      }
    });
    ['dragenter', 'dragover'].forEach(function (name) {
      zone.addEventListener(name, function (event) { event.preventDefault(); zone.classList.add('drag'); });
    });
    ['dragleave', 'drop'].forEach(function (name) {
      zone.addEventListener(name, function () { zone.classList.remove('drag'); });
    });
    zone.addEventListener('drop', function (event) {
      event.preventDefault();
      if (event.dataTransfer && event.dataTransfer.files.length) {
        input.files = event.dataTransfer.files;
        input.dispatchEvent(new Event('change'));
      }
    });
  });

  // Konfirmasi sebelum aksi yang tidak bisa dibatalkan.
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.getAttribute('data-confirm'))) { event.preventDefault(); }
    });
  });

  // Tutup menu mobile saat salah satu tautan diklik.
  document.querySelectorAll('.mnav a').forEach(function (link) {
    link.addEventListener('click', function () {
      var menu = link.closest('details');
      if (menu) { menu.removeAttribute('open'); }
    });
  });
})();

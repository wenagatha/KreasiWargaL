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

  // Popover notifikasi pada Beranda peserta.
  document.querySelectorAll('[data-notification-popover]').forEach(function (popover) {
    var toggle = popover.querySelector('[data-notification-toggle]');
    var sheet = popover.querySelector('[data-notification-sheet]');

    if (!toggle || !sheet) { return; }

    function closePopover() {
      sheet.hidden = true;
      toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
      var willOpen = sheet.hidden;
      sheet.hidden = !willOpen;
      toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
      if (!popover.contains(event.target)) { closePopover(); }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { closePopover(); }
    });
  });

  // Slider ilustrasi hero: tiga foto, berganti otomatis, dan dapat dipilih manual.
  document.querySelectorAll('[data-hero-slider]').forEach(function (slider) {
    var slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
    var dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));
    var activeIndex = 0;
    var timer;

    if (slides.length !== 3 || dots.length !== 3) { return; }

    function showSlide(index) {
      activeIndex = index;
      slides.forEach(function (slide, slideIndex) {
        var active = slideIndex === index;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });
      dots.forEach(function (dot, dotIndex) {
        var active = dotIndex === index;
        dot.classList.toggle('is-active', active);
        if (active) {
          dot.setAttribute('aria-current', 'true');
        } else {
          dot.removeAttribute('aria-current');
        }
      });
    }

    function stopSlider() {
      window.clearInterval(timer);
    }

    function startSlider() {
      stopSlider();
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
      timer = window.setInterval(function () {
        showSlide((activeIndex + 1) % slides.length);
      }, 4500);
    }

    dots.forEach(function (dot, index) {
      dot.addEventListener('click', function () {
        showSlide(index);
        startSlider();
      });
    });

    slider.addEventListener('mouseenter', stopSlider);
    slider.addEventListener('mouseleave', startSlider);
    slider.addEventListener('focusin', stopSlider);
    slider.addEventListener('focusout', startSlider);

    showSlide(0);
    startSlider();
  });
})();

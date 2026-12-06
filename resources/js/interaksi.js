// Interaksi tahap C2: progress scroll, parallax hero, sorotan langkah, ripple klik.
// Berdiri sendiri (tanpa import) supaya bisa diuji langsung di browser.
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function init() {
    // 1) Bar progres scroll di atas halaman (bukan animasi, tetap aktif)
    var bar = document.createElement('div');
    bar.id = 'scroll-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);

    var band = document.querySelector('[data-brand="band"]');
    var parallaxOn =
      !reduceMotion && band && window.matchMedia('(min-width: 768px)').matches;

    var ticking = false;
    function update() {
      ticking = false;
      var y = window.scrollY || window.pageYOffset || 0;
      var max = document.documentElement.scrollHeight - window.innerHeight;
      var p = max > 0 ? Math.min(Math.max(y / max, 0), 1) : 0;
      bar.style.transform = 'scaleX(' + p.toFixed(4) + ')';

      if (parallaxOn) {
        band.style.setProperty('--parallax', Math.min(y * 0.25, 160).toFixed(1) + 'px');
        band.style.setProperty('--hero-shift', Math.min(y * 0.08, 36).toFixed(1) + 'px');
      }
    }
    function onScroll() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    window.addEventListener('pageshow', update);
    update();

    // 2) Sorotan langkah "Cara mendaftar": langkah yang melewati tengah layar menjadi aktif
    var steps = document.querySelectorAll('[data-step]');
    if (steps.length && 'IntersectionObserver' in window && !reduceMotion) {
      document.documentElement.classList.add('steps-live');
      var stepObserver = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            entry.target.classList.toggle('is-active', entry.isIntersecting);
          });
        },
        { rootMargin: '-35% 0px -35% 0px', threshold: 0 }
      );
      steps.forEach(function (el) {
        stepObserver.observe(el);
      });
    }

    // 3) Ripple saat klik atau ketuk pada elemen [data-ripple]
    if (!reduceMotion) {
      document.addEventListener('pointerdown', function (event) {
        var target = event.target.closest ? event.target.closest('[data-ripple]') : null;
        if (!target) return;
        target.classList.add('has-ripple');
        var rect = target.getBoundingClientRect();
        var size = Math.max(rect.width, rect.height) * 2;
        var dot = document.createElement('span');
        dot.className = 'ripple-effect';
        dot.style.width = dot.style.height = size + 'px';
        dot.style.left = event.clientX - rect.left - size / 2 + 'px';
        dot.style.top = event.clientY - rect.top - size / 2 + 'px';
        target.appendChild(dot);
        dot.addEventListener('animationend', function () {
          if (dot.parentNode) dot.parentNode.removeChild(dot);
        });
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();

/* Import fonts */
import '@fontsource/poppins/400.css';
import '@fontsource/poppins/500.css';
import '@fontsource/poppins/600.css';
import '@fontsource/poppins/700.css';

// Update progress bar saat scroll
function initScrollProgress() {
  const bar = document.getElementById('scroll-progress-bar');
  if (!bar) return;

  function updateProgress() {
    const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
    const progress = totalHeight > 0 ? (window.scrollY / totalHeight) * 100 : 0;
    bar.style.width = progress + '%';
  }

  let animId = null;
  window.addEventListener('scroll', () => {
    if (animId) cancelAnimationFrame(animId);
    animId = requestAnimationFrame(updateProgress);
  });
}

initScrollProgress();

// Underline animation untuk nav links saat hover
document.querySelectorAll('a[data-nav-underline]').forEach(underline => {
  const link = underline.closest('a');
  if (!link) return;

  link.addEventListener('mouseenter', () => {
    underline.style.width = 'calc(100% - 24px)';
  });

  link.addEventListener('mouseleave', () => {
    underline.style.width = '0';
  });
});

// Step highlight dengan IntersectionObserver
const stepElements = document.querySelectorAll('[data-step]');
const stepObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      const stepNum = entry.target.dataset.step;
      const numberEl = entry.target.querySelector('[data-step-number]');
      if (numberEl) {
        numberEl.style.backgroundColor = 'var(--color-primary)';
      }
    }
  });
}, { threshold: 0.5 });

stepElements.forEach((el, idx) => {
  stepObserver.observe(el);
});

// Reveal animation dengan stagger
function initRevealAnimation() {
  const revealEls = document.querySelectorAll('[data-reveal]');
  
  revealEls.forEach((el) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(12px)';
    el.style.transition = 'opacity 600ms ease-out, transform 600ms ease-out';
  });

  // Trigger reveal saat halaman pertama kali load
  setTimeout(() => {
    revealEls.forEach((el) => {
      const delay = parseInt(el.dataset.revealDelay || 0) * 90;
      setTimeout(() => {
        el.style.opacity = '1';
        el.style.transform = 'translateY(0)';
      }, delay);
    });
  }, 100);
}

initRevealAnimation();

// Parallax pada hero dengan background-attachment
function initHeroParallax() {
  const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (isReducedMotion) return;

  const heroBand = document.getElementById('hero-band');
  if (!heroBand) return;

  function updateParallax() {
    const rect = heroBand.getBoundingClientRect();
    const isVisible = rect.top < window.innerHeight && rect.bottom > 0;
    
    if (isVisible && window.innerWidth >= 768) {
      const scrolled = window.scrollY;
      const offset = Math.min(scrolled * 0.25, 40);
      heroBand.style.backgroundPosition = `center calc(35% + ${offset}px)`;
    }
  }

  let animId = null;
  window.addEventListener('scroll', () => {
    if (animId) cancelAnimationFrame(animId);
    animId = requestAnimationFrame(updateParallax);
  });
}

initHeroParallax();

// Position indicator untuk navigasi intrasection (hanya tamu, hanya lg screens)
function initPositionIndicator() {
  const indicator = document.getElementById('position-indicator');
  if (!indicator) return;

  const sections = [
    { id: 'training-open', label: 'Pelatihan' },
    { id: 'registration-steps', label: 'Daftar' },
    { id: 'faq', label: 'FAQ' }
  ];

  // Create indicator dots
  const dots = sections.map((s, idx) => {
    const dot = document.createElement('button');
    dot.setAttribute('data-section-id', s.id);
    dot.className = 'w-2 h-2 rounded-full transition-colors duration-300 hover:w-3';
    dot.style.backgroundColor = 'var(--color-muted)';
    dot.setAttribute('aria-label', `Ke bagian ${s.label}`);
    
    dot.addEventListener('click', (e) => {
      e.preventDefault();
      const sectionEl = document.querySelector(`[data-section="${s.id}"]`);
      if (sectionEl) {
        sectionEl.scrollIntoView({ behavior: 'smooth' });
        // Highlight untuk 600ms
        sectionEl.style.outline = '2px solid var(--color-primary)';
        sectionEl.style.outlineOffset = '2px';
        setTimeout(() => {
          sectionEl.style.outline = 'none';
        }, 600);
      }
    });
    
    return dot;
  });

  indicator.append(...dots);

  // Update dots on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      const sectionId = entry.target.getAttribute('data-section');
      const dot = indicator.querySelector(`[data-section-id="${sectionId}"]`);
      if (!dot) return;

      if (entry.isIntersecting) {
        dot.style.backgroundColor = 'var(--color-primary)';
        dot.style.width = '0.75rem';
        dot.style.height = '0.75rem';
      } else {
        dot.style.backgroundColor = 'var(--color-muted)';
        dot.style.width = '0.5rem';
        dot.style.height = '0.5rem';
      }
    });
  }, { threshold: 0.3 });

  sections.forEach((s) => {
    const el = document.querySelector(`[data-section="${s.id}"]`);
    if (el) observer.observe(el);
  });
}

initPositionIndicator();

// Ripple effect untuk tombol dengan data-ripple
function initRippleEffect() {
  const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  
  document.querySelectorAll('[data-ripple]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      if (isReducedMotion) return;

      const rect = btn.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;

      const ripple = document.createElement('span');
      ripple.style.position = 'absolute';
      ripple.style.left = x + 'px';
      ripple.style.top = y + 'px';
      ripple.style.width = size + 'px';
      ripple.style.height = size + 'px';
      ripple.style.borderRadius = '50%';
      ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.5)';
      ripple.style.pointerEvents = 'none';
      ripple.style.animation = 'ripple 450ms ease-out forwards';
      
      // Adjust z-index and position context
      btn.style.position = 'relative';
      btn.style.overflow = 'hidden';
      
      btn.appendChild(ripple);
      
      setTimeout(() => ripple.remove(), 450);
    });
  });
}

initRippleEffect();

// Animasi tekan dan quota fill untuk kartu pelatihan
function initTrainingCardInteractions() {
  const isReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  
  document.querySelectorAll('[data-training-card]').forEach(card => {
    // Tekan: scale 0.98
    card.addEventListener('mousedown', function() {
      if (!isReducedMotion) {
        this.style.animation = 'none';
        this.offsetHeight; // Force reflow
        this.style.transform = 'scale(0.98)';
        this.style.transition = 'transform 80ms ease-out';
      }
    });
    
    card.addEventListener('mouseup', function() {
      if (!isReducedMotion) {
        this.style.transform = 'scale(1)';
        this.style.transition = 'transform 120ms cubic-bezier(.2,.7,.2,1)';
      }
    });
    
    card.addEventListener('mouseleave', function() {
      if (!isReducedMotion) {
        this.style.transform = 'scale(1)';
        this.style.transition = 'transform 120ms cubic-bezier(.2,.7,.2,1)';
      }
    });
    
    // Quota bar fill animation
    const quotaFill = card.querySelector('[data-quota-fill]');
    if (quotaFill) {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !quotaFill.classList.contains('filled')) {
            const parentDiv = quotaFill.parentElement;
            const persen = parseFloat(parentDiv.getAttribute('data-quota-persen')) || 0;
            
            if (!isReducedMotion) {
              setTimeout(() => {
                quotaFill.style.width = persen + '%';
              }, 50);
            } else {
              quotaFill.style.width = persen + '%';
            }
            
            quotaFill.classList.add('filled');
          }
        });
      }, { threshold: 0.1 });
      
      observer.observe(card);
    }
  });
}

initTrainingCardInteractions();

// Fungsi copy ke clipboard dan tampilkan toast
function initCopyToClipboard() {
  document.querySelectorAll('[data-copy]').forEach(el => {
    el.addEventListener('click', async (e) => {
      if (el.href.startsWith('mailto:') || el.href.startsWith('tel:')) {
        e.preventDefault();
        const text = el.textContent.trim();
        try {
          if (navigator.clipboard) {
            await navigator.clipboard.writeText(text);
            const toast = document.createElement('div');
            toast.textContent = 'Tersalin';
            toast.className = 'fixed bottom-4 right-4 px-4 py-2 rounded-lg text-sm font-semibold text-white z-50';
            toast.style.backgroundColor = 'var(--color-success)';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 2000);
          }
        } catch (err) {
          // Jika copy gagal, biarkan link mailto/tel berfungsi normal
          window.location.href = el.href;
        }
      }
    });
  });
}

initCopyToClipboard();

 window.Alpine = Alpine;

Alpine.start();

// ========== INTERAKSI TAHAP B ==========

// D) KEDIP REVEAL - Observer untuk [data-reveal] (kelas reveal-ready ditambah via layout <head>)
// 1) MUNCUL SAAT SCROLL (Reveal on Scroll)
document.addEventListener('DOMContentLoaded', function () {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!prefersReducedMotion) {
    // Setup IntersectionObserver
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target); // Hanya sekali
          }
        });
      },
      { threshold: 0.12 }
    );

    // Observasi semua elemen [data-reveal]
    document.querySelectorAll('[data-reveal]').forEach((el) => {
      // Set transition-delay dari atribut data-reveal-delay
      const delay = el.getAttribute('data-reveal-delay');
      if (delay) {
        const delayMs = parseInt(delay, 10) * 50; // 50ms per angka
        el.style.transitionDelay = delayMs + 'ms';
      }
      observer.observe(el);
    });
  }
});

// 2) ANGKA NAIK (Count To Animation)
document.addEventListener('DOMContentLoaded', function () {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (!prefersReducedMotion) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting && !entry.target.dataset.counted) {
            const targetStr = entry.target.getAttribute('data-count-to');
            const target = parseFloat(targetStr);

            // Skip jika target bukan angka (NaN)
            if (isNaN(target)) {
              entry.target.dataset.counted = 'true';
              return;
            }

            const duration = 800; // ms
            const start = Date.now();

            entry.target.dataset.counted = 'true'; // Cegah animasi berlipat

            const animate = () => {
              const elapsed = Date.now() - start;
              const progress = Math.min(elapsed / duration, 1);

              // EaseOut: 1 - (1 - progress)^3
              const eased = 1 - Math.pow(1 - progress, 3);
              const current = target * eased;

              // Tentukan jumlah desimal dari target
              const decimalPlaces = targetStr.includes('.')
                ? (targetStr.split('.')[1]?.length || 0)
                : 0;

              const displayValue = decimalPlaces > 0
                ? current.toFixed(decimalPlaces)
                : Math.round(current).toLocaleString('id-ID');

              entry.target.textContent = displayValue;

              if (progress < 1) {
                requestAnimationFrame(animate);
              } else {
                // Format final value with proper locale
                const finalValue = decimalPlaces > 0
                  ? target.toFixed(decimalPlaces)
                  : target.toLocaleString('id-ID');
                entry.target.textContent = finalValue;
              }
            };

            requestAnimationFrame(animate);
          }
        });
      },
      { threshold: 0.12 }
    );

    // Observasi semua elemen [data-count-to]
    document.querySelectorAll('[data-count-to]').forEach((el) => {
      observer.observe(el);
    });
  }
});

// 3) UMPAN BALIK AKSI (Form Submission & Loading State)
document.addEventListener('DOMContentLoaded', function () {
  const submitButtons = new Map(); // Simpan original state tombol

  // Simpan original innerHTML semua tombol submit di dalam dataset
  document.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]').forEach((button) => {
    button.dataset.originalHtml = button.innerHTML;
    submitButtons.set(button, button.innerHTML);
  });

  // Listener pageshow global (bfcache recovery)
  window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
      // Kembalikan semua tombol ke state awal
      submitButtons.forEach((originalHtml, button) => {
        button.disabled = false;
        button.setAttribute('aria-busy', 'false');
        button.innerHTML = originalHtml;
      });
    }
  });

  // Status memproses: disable submit button pada form submit
  document.querySelectorAll('form:not([data-no-loading])').forEach((form) => {
    form.addEventListener('submit', function (e) {
      // Jika default sudah dicegah, jangan lakukan apa pun
      if (e.defaultPrevented) {
        return;
      }

      // Jika validasi form gagal, jangan ubah tombol
      if (!form.checkValidity()) {
        return;
      }

      // Tunda satu tick (setTimeout 0)
      setTimeout(() => {
        // Cek lagi e.defaultPrevented
        if (e.defaultPrevented) {
          return;
        }

        // Gunakan e.submitter jika ada (fallback ke selektor)
        let submitButton = e.submitter || form.querySelector('button[type="submit"], button:not([type]), input[type="submit"]');

        if (submitButton && submitButtons.has(submitButton)) {
          const loadingText = submitButton.getAttribute('data-loading-text') || 'Memproses...';
          const originalHtml = submitButtons.get(submitButton);

          submitButton.disabled = true;
          submitButton.setAttribute('aria-busy', 'true');
          submitButton.innerHTML = loadingText;
        }
      }, 0);
    });
  });
});

// 4) PENCARIAN KATALOG LANGSUNG (Live Search)
document.addEventListener('DOMContentLoaded', function () {
  const form = document.querySelector('form[data-katalog-search]');
  if (!form) return;

  const resultsContainer = document.getElementById('hasil-katalog');
  if (!resultsContainer) return;

  let abortController = null;
  let searchTimeout = null;

  const performSearch = () => {
    // Batalkan fetch sebelumnya
    if (abortController) {
      abortController.abort();
    }
    abortController = new AbortController();

    // Ambil data form
    const formData = new FormData(form);
    const params = new URLSearchParams(formData);

    // Cek minimal 2 karakter untuk input q atau kosong
    const q = formData.get('q') || '';
    if (q.length > 0 && q.length < 2) {
      return;
    }

    // Tampilkan status loading
    const statusEl = form.querySelector('[data-search-status]') || (() => {
      const el = document.createElement('div');
      el.setAttribute('aria-live', 'polite');
      el.style.fontSize = '0.875rem';
      el.style.color = 'var(--color-muted)';
      el.style.marginTop = '0.5rem';
      form.appendChild(el);
      return el;
    })();
    statusEl.textContent = 'Memuat...';

    // Fetch ke URL yang sama dengan query string
    const url = form.action + '?' + params.toString();
    fetch(url, {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
      signal: abortController.signal,
    })
      .then((response) => {
        if (!response.ok) throw new Error('Network response not ok');
        return response.text();
      })
      .then((html) => {
        // Parse respons HTML dan cari #hasil-katalog
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newResults = doc.getElementById('hasil-katalog');

        if (newResults) {
          resultsContainer.innerHTML = newResults.innerHTML;
        }

        // Perbarui URL lewat history.replaceState
        window.history.replaceState({}, '', url);

        // Hapus status loading
        statusEl.textContent = '';
      })
      .catch((error) => {
        if (error.name !== 'AbortError') {
          statusEl.textContent = 'Gagal memuat hasil.';
          console.error('Search error:', error);
        }
      });
  };

  // Debounce 350ms untuk input q
  form.querySelectorAll('input, select').forEach((field) => {
    if (field.type === 'text' || field.type === 'search') {
      // Input teks: gunakan 'input' event
      field.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 350);
      });
    } else if (field.tagName === 'SELECT' || field.type === 'checkbox' || field.type === 'radio' || field.type === 'date') {
      // Select/checkbox/date/radio: gunakan 'change' event
      field.addEventListener('change', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 350);
      });
    }
  });
});

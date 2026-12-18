(() => {
  'use strict';
  const cfg = window.tdUiConfig || {};

  /* Header shadow on scroll + back-to-top */
  const header = document.querySelector('.site-header');
  const onScroll = () => {
    if (header) header.classList.toggle('is-scrolled', window.scrollY > 12);
    if (topBtn) topBtn.classList.toggle('is-visible', window.scrollY > 700);
  };
  let topBtn = null;
  function buildTopButton() {
    topBtn = document.createElement('button');
    topBtn.type = 'button';
    topBtn.className = 'td-back-top';
    topBtn.setAttribute('aria-label', 'Revenir en haut de la page');
    topBtn.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4l-8 8h5v8h6v-8h5l-8-8z"/></svg>';
    topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.body.appendChild(topBtn);
  }
  if (document.readyState !== 'loading') buildTopButton(); else document.addEventListener('DOMContentLoaded', buildTopButton);
  window.addEventListener('scroll', onScroll, { passive: true });

  /* Toast */
  let toastTimer = null;
  function toast(message) {
    let el = document.querySelector('.td-toast');
    if (!el) { el = document.createElement('div'); el.className = 'td-toast'; el.setAttribute('role', 'status'); document.body.appendChild(el); }
    el.textContent = message;
    el.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove('is-visible'), 2400);
  }

  /* Reveal on scroll */
  function initReveal() {
    const els = document.querySelectorAll('[data-reveal], .destination-card, .zone-card, .feature, .gallery-item, .photo-card');
    if (!els.length || !('IntersectionObserver' in window)) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) return;
    els.forEach(el => el.classList.add('reveal'));
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
      });
    }, { rootMargin: '0px 0px -40px 0px', threshold: 0.06 });
    els.forEach(el => io.observe(el));
  }

  /* Animated counters */
  function initCounters() {
    const els = document.querySelectorAll('[data-count]');
    if (!els.length || !('IntersectionObserver' in window)) return;
    const run = el => {
      const target = parseFloat(el.dataset.count);
      const suffix = el.dataset.suffix || '';
      const decimals = parseInt(el.dataset.decimals || '0', 10);
      const dur = 1100;
      const start = performance.now();
      const step = now => {
        const p = Math.min((now - start) / dur, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = (target * eased).toLocaleString('fr-FR', { minimumFractionDigits: decimals, maximumFractionDigits: decimals }) + suffix;
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    const io = new IntersectionObserver(entries => {
      entries.forEach(entry => { if (entry.isIntersecting) { run(entry.target); io.unobserve(entry.target); } });
    }, { threshold: 0.4 });
    els.forEach(el => io.observe(el));
  }

  /* Copy link buttons */
  function initCopy() {
    document.addEventListener('click', e => {
      const btn = e.target.closest('[data-copy-url]');
      if (!btn) return;
      const url = btn.dataset.copyUrl || window.location.href;
      const done = () => { toast(cfg.copied || 'Lien copié'); btn.classList.add('is-copied'); setTimeout(() => btn.classList.remove('is-copied'), 1500); };
      if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(url).then(done).catch(() => fallbackCopy(url, done));
      else fallbackCopy(url, done);
    });
  }
  function fallbackCopy(text, done) {
    const ta = document.createElement('textarea');
    ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ }
    document.body.removeChild(ta);
  }

  /* Lightbox */
  function initLightbox() {
    const sel = '.gallery-item a, [data-lightbox]';
    let links = [];
    let index = 0;
    let box = null;
    function build() {
      box = document.createElement('div');
      box.className = 'td-lightbox';
      box.setAttribute('role', 'dialog');
      box.setAttribute('aria-modal', 'true');
      box.innerHTML = '<button type="button" class="td-lightbox-close" aria-label="' + (cfg.close || 'Fermer') + '">×</button>' +
        '<button type="button" class="td-lightbox-nav is-prev" aria-label="Image précédente">‹</button>' +
        '<figure class="td-lightbox-figure"><img alt=""><figcaption></figcaption></figure>' +
        '<button type="button" class="td-lightbox-nav is-next" aria-label="Image suivante">›</button>';
      document.body.appendChild(box);
      box.querySelector('.td-lightbox-close').addEventListener('click', close);
      box.querySelector('.is-prev').addEventListener('click', () => show(index - 1));
      box.querySelector('.is-next').addEventListener('click', () => show(index + 1));
      box.addEventListener('click', e => { if (e.target === box) close(); });
      document.addEventListener('keydown', e => {
        if (!box.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);
      });
    }
    function show(i) {
      if (!links.length) return;
      index = (i + links.length) % links.length;
      const a = links[index];
      const img = a.querySelector('img');
      const fig = a.closest('figure');
      const caption = fig ? fig.querySelector('figcaption') : a.closest('p')?.parentElement?.querySelector('figcaption');
      const preview = box.querySelector('img');
      preview.src = a.getAttribute('href');
      preview.alt = img ? img.alt : '';
      box.querySelector('figcaption').innerHTML = caption ? caption.innerHTML : '';
      box.querySelector('.is-prev').style.display = links.length > 1 ? '' : 'none';
      box.querySelector('.is-next').style.display = links.length > 1 ? '' : 'none';
    }
    function open(list, i) {
      if (!box) build();
      links = list; show(i);
      box.classList.add('is-open');
      document.body.classList.add('td-lightbox-open');
      box.querySelector('.td-lightbox-close').focus();
    }
    function close() {
      if (!box) return;
      box.classList.remove('is-open');
      document.body.classList.remove('td-lightbox-open');
    }
    document.addEventListener('click', e => {
      const a = e.target.closest(sel);
      if (!a || !a.getAttribute('href')) return;
      const href = a.getAttribute('href');
      if (!/\.(jpe?g|png|webp|gif)(\?|$)/i.test(href) && !a.hasAttribute('data-lightbox')) return;
      const scope = a.closest('.gallery-grid, .photo-record, .archive-gallery, .photo-grid') || document;
      const list = Array.from(scope.querySelectorAll(sel)).filter(x => x.getAttribute('href'));
      e.preventDefault();
      open(list, Math.max(0, list.indexOf(a)));
    });
  }

  /* Auto-submit archive filter selects for a snappier feel */
  function initFilterForms() {
    document.querySelectorAll('form.archive-filters select').forEach(sel => {
      sel.addEventListener('change', () => { if (sel.form) sel.form.requestSubmit ? sel.form.requestSubmit() : sel.form.submit(); });
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initReveal(); initCounters(); initCopy(); initLightbox(); initFilterForms(); onScroll();
  });
})();

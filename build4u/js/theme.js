/* Build4U native theme interactions. No framework or build step required. */
(() => {
  'use strict';
  const $ = (selector, scope = document) => scope.querySelector(selector);
  const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

  function initTheme() {
    document.documentElement.setAttribute('data-theme', 'light');
    try { localStorage.removeItem('build4u-theme'); } catch (error) {}
    $$('.theme-toggle').forEach((button) => button.remove());
  }
  function initDrawer() {
    const drawer = $('.drawer'), backdrop = $('.drawer-backdrop');
    const openButton = $('.site-header .icon-btn[aria-label="Open menu"]');
    const closeButton = $('.drawer .icon-btn[aria-label="Close menu"]');
    if (!drawer || !backdrop || !openButton) return;
    drawer.inert = true;
    const close = () => {
      if (!drawer.classList.contains('open')) return;
      drawer.classList.remove('open'); backdrop.classList.remove('show');
      drawer.setAttribute('aria-hidden', 'true'); drawer.inert = true; openButton.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('drawer-open'); openButton.focus({ preventScroll: true });
    };
    const open = () => {
      drawer.inert = false; drawer.classList.add('open'); backdrop.classList.add('show');
      drawer.setAttribute('aria-hidden', 'false'); openButton.setAttribute('aria-expanded', 'true');
      document.body.classList.add('drawer-open'); closeButton?.focus({ preventScroll: true });
    };
    openButton.addEventListener('click', open);
    closeButton?.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    drawer.addEventListener('click', (event) => { if (event.target.closest('a')) close(); });
    document.addEventListener('keydown', (event) => {
      if (!drawer.classList.contains('open')) return;
      if (event.key === 'Escape') close();
      if (event.key === 'Tab') {
        const focusable = $$('button, a[href]', drawer).filter((item) => !item.disabled);
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
      }
    });
  }
  function initFaqs() {
    $$('.faq-q').forEach((button) => button.addEventListener('click', () => {
      const item = button.closest('.faq'), isOpen = item?.classList.toggle('open') || false;
      button.setAttribute('aria-expanded', String(isOpen));
    }));
  }
  function initScrollEffects() {
    const header = $('.site-header'), progress = $('.scroll-progress');
    const actions = $('.mobile-bar'), topButton = $('.bar-top');
    let lastY = 0, direction = 0;
    const setTopVisible = (visible) => {
      if (!topButton) return;
      topButton.classList.toggle('is-visible', visible);
      topButton.setAttribute('aria-hidden', visible ? 'false' : 'true');
      topButton.inert = !visible;
    };
    const setActionsVisible = (visible) => {
      if (!actions) return;
      if (!visible && actions.contains(document.activeElement)) document.activeElement.blur();
      actions.classList.toggle('is-visible', visible);
      actions.setAttribute('aria-hidden', visible ? 'false' : 'true');
      actions.inert = !visible;
    };
    if (actions) {
      const path = window.location.pathname.replace(/\/$/, '');
      $$('[data-bar-page]', actions).forEach((link) => {
        const page = link.getAttribute('data-bar-page');
        if (path === '/' + page || (page === 'services' && path.startsWith('/services/'))) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
      });
    }
    setActionsVisible(false);
    setTopVisible(false);
    const update = () => {
      const y = Math.max(0, window.scrollY || 0);
      if (y !== lastY) direction = y > lastY ? 1 : -1;
      lastY = y;
      header?.classList.toggle('scrolled', y > 24);
      const max = document.documentElement.scrollHeight - window.innerHeight;
      if (progress) progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
      setActionsVisible(y >= 100 && direction >= 0);
      setTopVisible(max > 0 && y >= 320);
    };
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    window.addEventListener('pageshow', update);
    topButton?.addEventListener('click', () => {
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
    });
    update();
    const items = $$('.reveal, [data-reveal]');
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible', 'in');
          observer.unobserve(entry.target);
        }
      }), { threshold: 0.12 });
      items.forEach((item) => observer.observe(item));
    } else items.forEach((item) => item.classList.add('visible', 'in'));
  }
  function initModal() {
    const modal = $('.modal-bg');
    if (!modal) return;
    let previousFocus = null;
    const close = () => {
      if (!modal.classList.contains('open')) return;
      modal.classList.remove('show', 'open'); modal.setAttribute('aria-hidden', 'true'); modal.inert = true;
      document.body.classList.remove('modal-open'); previousFocus?.focus({ preventScroll: true });
    };
    modal.inert = true;
    $$('.modal-x', modal).forEach((button) => button.addEventListener('click', close));
    modal.addEventListener('click', (event) => { if (event.target === modal) close(); });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') close();
      if (event.key === 'Tab' && modal.classList.contains('open')) {
        const focusable = $$('button, input, select, a[href]', modal).filter((item) => !item.disabled);
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
      }
    });
    $$('.nav-cta-desktop, .hero-ctas .btn, .center-cta .btn, .btn-primary').forEach((button) => {
      if (button.closest('.modal-bg') || button.matches('a') || button.type === 'submit') return;
      button.addEventListener('click', () => {
        previousFocus = button;
        modal.classList.add('show', 'open'); modal.setAttribute('aria-hidden', 'false'); modal.inert = false;
        document.body.classList.add('modal-open'); $('.modal-x', modal)?.focus({ preventScroll: true });
      });
    });
    $('form', modal)?.addEventListener('submit', (event) => {
      event.preventDefault();
      const name = $('#cname', modal)?.value.trim() || '';
      const phone = $('#cphone', modal)?.value.trim() || '';
      const service = $('#cservice', modal)?.value || 'Not sure yet';
      const message = "Hello Build4U team, I'd like a consultation.\nName: " + name + "\nPhone: " + phone + "\nInterested in: " + service;
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
      close();
    });
  }
  function initIndustries() {
    $$('[data-industries]').forEach((section) => {
      const filters = $$('[data-industry-filter]', section), cards = $$('[data-industry-card]', section);
      const announcement = $('[data-industry-results]', section);
      filters.forEach((button) => button.addEventListener('click', () => {
        const selected = button.getAttribute('data-industry-filter');
        filters.forEach((filter) => filter.setAttribute('aria-pressed', String(filter === button)));
        cards.forEach((card) => {
          const match = selected === 'all' || card.getAttribute('data-category') === selected;
          card.hidden = !match;
        });
        if (announcement) announcement.textContent = selected === 'all' ? 'All industries shown.' : button.textContent.trim() + ' shown.';
      }));
    });
  }
  function initContactForm() {
    const form = $('.form-card'); if (!form) return;
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const value = (selector) => $(selector, form)?.value.trim() || '';
      const lines = ["Hello Build4U team, I'd like a consultation.",
        'Name: ' + value('#c-name'), value('#c-business') && 'Business: ' + value('#c-business'),
        value('#c-industry') && 'Industry: ' + value('#c-industry'),
        'Phone: ' + value('#c-phone'), value('#c-email') && 'Email: ' + value('#c-email'),
        'Interested in: ' + (value('#c-service') || 'Not sure yet'),
        'Preferred contact: ' + (value('#c-method') || 'WhatsApp'),
        value('#c-message') && 'Message: ' + value('#c-message')].filter(Boolean).join('\n');
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(lines), '_blank', 'noopener,noreferrer');
    });
  }
  function initNewsletter() {
    $$('.news-form, .news form').forEach((form) => form.addEventListener('submit', (event) => {
      event.preventDefault();
      const email = $('input[type="email"]', form)?.value.trim(); if (!email) return;
      const message = 'Please add this email to the Build4U newsletter: ' + email;
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
    }));
  }
  function init() { initTheme(); initDrawer(); initFaqs(); initScrollEffects(); initModal(); initIndustries(); initContactForm(); initNewsletter(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();

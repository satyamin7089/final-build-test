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
    const close = () => {
      drawer.classList.remove('open'); backdrop.classList.remove('show');
      drawer.setAttribute('aria-hidden', 'true'); openButton.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('drawer-open'); openButton.focus({ preventScroll: true });
    };
    const open = () => {
      drawer.classList.add('open'); backdrop.classList.add('show');
      drawer.setAttribute('aria-hidden', 'false'); openButton.setAttribute('aria-expanded', 'true');
      document.body.classList.add('drawer-open'); closeButton?.focus({ preventScroll: true });
    };
    openButton.addEventListener('click', open);
    closeButton?.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    drawer.addEventListener('click', (event) => { if (event.target.closest('a')) close(); });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && drawer.classList.contains('open')) close();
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
    let lastY = window.scrollY || 0;
    let visible = false;
    const setVisible = (next) => {
      visible = next;
      [actions, topButton].filter(Boolean).forEach((item) => {
        item.classList.toggle('is-visible', visible);
        item.setAttribute('aria-hidden', visible ? 'false' : 'true');
        item.inert = !visible;
      });
    };
    setVisible(false);
    const update = () => {
      const y = Math.max(0, window.scrollY || 0);
      header?.classList.toggle('scrolled', y > 24);
      if (progress) {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        progress.style.transform = 'scaleX(' + (max > 0 ? y / max : 0) + ')';
      }
      const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
      const threshold = 100;
      if (y < lastY - 1) setVisible(false);
      else if (y > lastY + 1 && maxScroll > 0 && y >= threshold) setVisible(true);
      if (y < threshold) setVisible(false);
      lastY = y;
    };
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    topButton?.addEventListener('click', () => {
      setVisible(false);
      window.scrollTo({ top: 0, behavior: 'smooth' });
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
    const close = () => { modal.classList.remove('show', 'open'); document.body.classList.remove('modal-open'); };
    $$('.modal-x', modal).forEach((button) => button.addEventListener('click', close));
    modal.addEventListener('click', (event) => { if (event.target === modal) close(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });
    $$('.nav-cta-desktop, .hero-ctas .btn, .center-cta .btn, .btn-primary').forEach((button) => {
      if (button.closest('.modal-bg') || button.matches('a')) return;
      button.addEventListener('click', () => {
        modal.classList.add('show', 'open'); document.body.classList.add('modal-open');
        $('.modal-x', modal)?.focus({ preventScroll: true });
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
  function initContactForm() {
    const form = $('.form-card'); if (!form) return;
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const value = (selector) => $(selector, form)?.value.trim() || '';
      const lines = ["Hello Build4U team, I'd like a consultation.",
        'Name: ' + value('#c-name'), value('#c-business') && 'Business: ' + value('#c-business'),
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
  function init() { initTheme(); initDrawer(); initFaqs(); initScrollEffects(); initModal(); initContactForm(); initNewsletter(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();

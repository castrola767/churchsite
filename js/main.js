/**
 * Community Fellowship Church – Kanyariri
 * main.js — All site-wide interactivity
 */

document.addEventListener('DOMContentLoaded', function () {

  // ── MOBILE MENU ──────────────────────────────────────────
  const mobileMenu  = document.getElementById('mobileMenu');
  const hamburger   = document.getElementById('hamburger');
  const mobileClose = document.getElementById('mobileClose');

  function openMenu()  { if (mobileMenu) mobileMenu.classList.add('open'); }
  function closeMenu() { if (mobileMenu) mobileMenu.classList.remove('open'); }

  if (hamburger)   hamburger.addEventListener('click', openMenu);
  if (mobileClose) mobileClose.addEventListener('click', closeMenu);
  if (mobileMenu)  mobileMenu.querySelectorAll('a').forEach(l => l.addEventListener('click', closeMenu));

  // ── STICKY NAV SHADOW ────────────────────────────────────
  window.addEventListener('scroll', () => {
    const nav = document.querySelector('nav');
    if (nav) nav.style.boxShadow = window.scrollY > 20 ? '0 4px 28px rgba(0,0,0,.22)' : 'none';
  });

  // ── FILTER BUTTONS ───────────────────────────────────────
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const bar = this.closest('.filter-bar');
      if (bar) bar.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      const filter = this.dataset.filter;
      if (!filter) return;

      document.querySelectorAll('[data-category]').forEach(card => {
        const show = filter === 'all' || card.dataset.category === filter;
        card.style.display = show ? '' : 'none';
        if (show) card.style.animation = 'fadeUp .4s ease both';
      });
    });
  });

  // ── CONTACT FORM ─────────────────────────────────────────
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      showSuccess('contactSuccess', '✅ Message sent! We\'ll get back to you soon. God bless you! 🙏');
      this.reset();
    });
  }

  // ── GIVE FORM ────────────────────────────────────────────
  const giveForm = document.getElementById('giveForm');
  if (giveForm) {

    // Amount buttons
    document.querySelectorAll('.amount-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const c = document.getElementById('customAmount');
        if (c) c.value = '';
      });
    });

    // Frequency tabs
    document.querySelectorAll('.freq-tab').forEach(tab => {
      tab.addEventListener('click', function () {
        document.querySelectorAll('.freq-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
      });
    });

    giveForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const active = document.querySelector('.amount-btn.active');
      const custom = document.getElementById('customAmount');
      const amt = (custom && custom.value) ? 'KES ' + custom.value : (active ? active.textContent : 'an amount');
      showSuccess('giveSuccess', `🙏 Thank you for your generous gift of ${amt}! A receipt has been emailed.`);
      this.reset();
    });
  }

  // ── SCROLL REVEAL ────────────────────────────────────────
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('revealed'); io.unobserve(e.target); } });
    }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
  }

  // ── SALVATION ACCORDION (if present) ────────────────────
  document.querySelectorAll('.accord-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const item = this.closest('.accord-item');
      const body = item.querySelector('.accord-body');
      const open = item.classList.contains('open');
      document.querySelectorAll('.accord-item').forEach(i => {
        i.classList.remove('open');
        i.querySelector('.accord-body').style.maxHeight = '0';
      });
      if (!open) {
        item.classList.add('open');
        body.style.maxHeight = body.scrollHeight + 'px';
      }
    });
  });

  // ── HELPER ───────────────────────────────────────────────
  function showSuccess(id, msg) {
    const el = document.getElementById(id);
    if (!el) return;
    el.textContent = msg;
    el.style.display = 'block';
    setTimeout(() => { el.style.display = 'none'; }, 6000);
  }

});

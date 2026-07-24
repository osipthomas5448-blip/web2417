/* GridGuard Pest Control — Main JS */

/* ============================================================
   LEAD POPUP
============================================================ */
function openPopup() {
  document.getElementById('leadPopup').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closePopup() {
  document.getElementById('leadPopup').classList.remove('open');
  document.body.style.overflow = '';
}

/* ============================================================
   BLOG HELPERS — merges static data file + any localStorage blogs
============================================================ */
function getAllBlogs() {
  var staticBlogs = (typeof BLOGS !== 'undefined') ? BLOGS : [];
  var adminBlogs = [];
  try {
    var stored = localStorage.getItem('gg_admin_blogs');
    if (stored) adminBlogs = JSON.parse(stored);
  } catch (e) { adminBlogs = []; }
  var merged = staticBlogs.concat(adminBlogs);
  merged.sort(function (a, b) { return new Date(b.dateISO) - new Date(a.dateISO); });
  return merged;
}

function findBlogBySlug(slug) {
  return getAllBlogs().find(function (b) { return b.slug === slug; });
}

/* ============================================================
   INIT
============================================================ */
document.addEventListener('DOMContentLoaded', function () {

  // Popup overlay close
  var overlay = document.getElementById('leadPopup');
  if (overlay) {
    overlay.addEventListener('click', function (e) {
      if (e.target === overlay) closePopup();
    });
  }

  // All [data-popup] elements
  document.querySelectorAll('[data-popup]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      openPopup();
    });
  });

  // Lead popup form
  var form = document.getElementById('leadForm');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var consent = form.querySelector('[name="consent"]');
      if (consent && !consent.checked) {
        alert('Please agree to our Privacy Policy and Terms & Conditions to continue.');
        return;
      }
      document.getElementById('formContent').style.display = 'none';
      document.getElementById('formSuccess').style.display = 'block';
    });
  }

  // Contact page form
  var contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var consent = contactForm.querySelector('[name="consent"]');
      if (consent && !consent.checked) {
        alert('Please agree to our Privacy Policy and Terms & Conditions to continue.');
        return;
      }
      document.getElementById('contactFormWrap').style.display = 'none';
      document.getElementById('contactSuccess').style.display = 'block';
    });
  }

  initCookieBanner();
  initMobileNav();
  setActiveNav();
  initFAQ();
});

/* ============================================================
   COOKIE BANNER
============================================================ */
function initCookieBanner() {
  if (localStorage.getItem('gg_cookie_consent')) return;
  var banner = document.getElementById('cookieBanner');
  if (!banner) return;
  setTimeout(function () { banner.classList.add('show'); }, 900);
  document.getElementById('cookieAccept') && document.getElementById('cookieAccept').addEventListener('click', function () {
    localStorage.setItem('gg_cookie_consent', 'accepted');
    banner.classList.remove('show');
  });
  document.getElementById('cookieDecline') && document.getElementById('cookieDecline').addEventListener('click', function () {
    localStorage.setItem('gg_cookie_consent', 'declined');
    banner.classList.remove('show');
  });
}

/* ============================================================
   MOBILE NAV
============================================================ */
function initMobileNav() {
  var hamburger = document.getElementById('hamburger');
  var mobileMenu = document.getElementById('mobileMenu');
  var mobileClose = document.getElementById('mobileClose');
  hamburger && hamburger.addEventListener('click', function () { mobileMenu.classList.add('open'); });
  mobileClose && mobileClose.addEventListener('click', function () { mobileMenu.classList.remove('open'); });
  mobileMenu && mobileMenu.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', function () { mobileMenu.classList.remove('open'); });
  });
}

/* ============================================================
   ACTIVE NAV LINK
============================================================ */
function setActiveNav() {
  var filename = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-links a').forEach(function (link) {
    if (link.getAttribute('href') === filename) link.classList.add('active');
  });
}

/* ============================================================
   FAQ ACCORDION
============================================================ */
function initFAQ() {
  document.querySelectorAll('.faq-item').forEach(function (item) {
    var q = item.querySelector('.faq-question');
    if (!q) return;
    q.addEventListener('click', function () {
      var isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(function (i) { i.classList.remove('open'); });
      if (!isOpen) item.classList.add('open');
    });
  });
}

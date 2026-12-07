document.addEventListener('DOMContentLoaded', function () {
  'use strict';
  var root = document.documentElement;
  var body = document.body;
  var burger = document.querySelector('.burger');
  var nav = document.querySelector('.main-nav');
  var closeButton = document.querySelector('.nav-close');
  var backdrop = document.querySelector('.menu-backdrop');
  var mobileQuery = window.matchMedia('(max-width: 900px)');

  function closeMenu() {
    if (!nav || !burger) return;
    nav.classList.remove('is-open');
    body.classList.remove('menu-open');
    burger.setAttribute('aria-expanded', 'false');
    burger.setAttribute('aria-label', (window.sanayeeweeklyData || {}).menuOpen || 'Open menu');
    if (backdrop) backdrop.classList.remove('is-visible');
  }
  function openMenu() {
    if (!nav || !burger || !mobileQuery.matches) return;
    nav.classList.add('is-open');
    body.classList.add('menu-open');
    burger.setAttribute('aria-expanded', 'true');
    burger.setAttribute('aria-label', (window.sanayeeweeklyData || {}).menuClose || 'Close menu');
    if (backdrop) backdrop.classList.add('is-visible');
    var first = nav.querySelector('.menu>li>a');
    if (first) first.focus({preventScroll:true});
  }
  if (burger && nav) burger.addEventListener('click', function () {
    nav.classList.contains('is-open') ? closeMenu() : openMenu();
  });
  if (closeButton) closeButton.addEventListener('click', closeMenu);
  if (backdrop) backdrop.addEventListener('click', closeMenu);
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeMenu();
  });
  if (nav) {
    nav.querySelectorAll('.submenu-toggle').forEach(function (button) {
      button.addEventListener('click', function (event) {
        event.preventDefault();
        var item = button.closest('.menu-item-has-children');
        if (!item) return;
        var expanded = item.classList.toggle('is-submenu-open');
        button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      });
    });
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        if (mobileQuery.matches && !link.parentElement.classList.contains('menu-item-has-children')) closeMenu();
      });
    });
  }
  function viewportChanged() { if (!mobileQuery.matches) closeMenu(); }
  if (mobileQuery.addEventListener) mobileQuery.addEventListener('change', viewportChanged);
  else mobileQuery.addListener(viewportChanged);

  document.querySelectorAll('.copy-link').forEach(function (button) {
    button.addEventListener('click', function () {
      var url = button.getAttribute('data-url') || window.location.href;
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(function () {
          button.textContent = (window.sanayeeweeklyData || {}).copied || 'Copied';
        }).catch(function () { window.prompt('Copy link', url); });
      } else window.prompt('Copy link', url);
    });
  });

  function applyTheme(mode, button) {
    root.setAttribute('data-theme', mode);
    if (button) {
      button.setAttribute('aria-pressed', mode === 'dark' ? 'true' : 'false');
      button.setAttribute('aria-label', mode === 'dark' ? 'روښانه بڼه فعالول' : 'تیاره بڼه فعالول');
      var icon = button.querySelector('[data-theme-icon]');
      if (icon) icon.textContent = mode === 'dark' ? '☀' : '☾';
    }
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', mode === 'dark' ? '#0d2432' : '#075985');
    try { localStorage.setItem('sanayeeweekly-theme', mode); } catch (error) {}
  }

  var themeToggle = document.querySelector('.theme-toggle');
  var initialTheme = 'light';
  try {
    var savedTheme = localStorage.getItem('sanayeeweekly-theme');
    if (savedTheme === 'dark' || savedTheme === 'light') initialTheme = savedTheme;
  } catch (error) {}
  root.setAttribute('data-theme', initialTheme);
  if (themeToggle) {
    themeToggle.setAttribute('aria-pressed', initialTheme === 'dark' ? 'true' : 'false');
    themeToggle.setAttribute('aria-label', initialTheme === 'dark' ? 'روښانه بڼه فعالول' : 'تیاره بڼه فعالول');
    var initialIcon = themeToggle.querySelector('[data-theme-icon]');
    if (initialIcon) initialIcon.textContent = initialTheme === 'dark' ? '☀' : '☾';
  }

  // Delegated click handling also works when the header is refreshed or replaced.
  document.addEventListener('click', function (event) {
    var button = event.target && event.target.closest ? event.target.closest('.theme-toggle') : null;
    if (!button) return;
    event.preventDefault();
    var nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    applyTheme(nextTheme, button);
  });
});
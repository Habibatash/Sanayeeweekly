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

  // Bind the visible toggle directly so mobile taps and clicks behave consistently.
  if (themeToggle) {
    themeToggle.addEventListener('click', function (event) {
      event.preventDefault();
      var nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(nextTheme, themeToggle);
    });
  }

  // The language menu also has a safe fallback when Polylang is unavailable on shared hosting.
  document.querySelectorAll('[data-language-dropdown]').forEach(function (dropdown) {
    dropdown.querySelectorAll('[data-language-choice]').forEach(function (choice) {
      choice.addEventListener('click', function () {
        var lang = choice.getAttribute('data-language-choice');
        if (['ps', 'fa', 'en', 'ar'].indexOf(lang) === -1) return;
        try { localStorage.setItem('sanayeeweekly-language', lang); } catch (error) {}
        var secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = 'sanayeeweekly_lang=' + encodeURIComponent(lang) +
          '; path=/; max-age=31536000; SameSite=Lax' + secure;
        window.location.reload();
      });
    });
  });

  // The calendar preference is separate from the language and is shared by every page.
  document.querySelectorAll('[data-calendar-dropdown]').forEach(function (dropdown) {
    dropdown.querySelectorAll('[data-calendar-choice]').forEach(function (choice) {
      choice.addEventListener('click', function () {
        var calendar = choice.getAttribute('data-calendar-choice');
        if (['gregorian', 'solar', 'lunar'].indexOf(calendar) === -1) return;
        try { localStorage.setItem('sanayeeweekly-calendar', calendar); } catch (error) {}
        var secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = 'sanayeeweekly_calendar=' + encodeURIComponent(calendar) +
          '; path=/; max-age=31536000; SameSite=Lax' + secure;
        window.location.reload();
      });
    });
  });
});
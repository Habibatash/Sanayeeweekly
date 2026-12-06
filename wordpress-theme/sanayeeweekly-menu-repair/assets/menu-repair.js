(function () {
  'use strict';
  function initSanayeeMenuRepair() {
    var nav = document.getElementById('primary-navigation') || document.querySelector('header.site-header .main-nav');
    var burger = document.getElementById('burger') || document.querySelector('.burger');
    if (!nav || !burger) return;
    var header = nav.closest('header.site-header') || document.querySelector('header.site-header') || nav.parentElement;
    var closeButton = document.getElementById('nav-close') || nav.querySelector('.nav-close');
    var overlay = document.getElementById('nav-overlay') || document.querySelector('.nav-overlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.id = 'nav-overlay';
      overlay.className = 'nav-overlay';
      overlay.setAttribute('aria-hidden', 'true');
    }
    if (header && overlay.parentElement !== header) header.appendChild(overlay);
    overlay.classList.add('sw-menu-overlay');
    var mobile = window.matchMedia ? window.matchMedia('(max-width: 1000px)') : { matches: window.innerWidth <= 1000 };
    var savedScroll = 0, isOpen = false;

    function directChild(item, selector) {
      for (var i = 0; i < item.children.length; i++) {
        if (item.children[i].matches && item.children[i].matches(selector)) return item.children[i];
      }
      return null;
    }
    function hasSubmenu(item) { return !!directChild(item, '.sub-menu'); }
    function setSubmenu(item, open) {
      item.classList.toggle('open', open);
      item.classList.toggle('is-open', open);
      item.classList.toggle('is-submenu-open', open);
      var button = directChild(item, '.submenu-toggle, .sw-menu-subtoggle');
      if (button) button.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    Array.prototype.forEach.call(nav.querySelectorAll('.menu-item-has-children'), function (item) {
      if (!hasSubmenu(item) || directChild(item, '.submenu-toggle, .sw-menu-subtoggle')) return;
      var link = directChild(item, 'a');
      if (!link) return;
      var button = document.createElement('button');
      button.type = 'button';
      button.className = 'sw-menu-subtoggle';
      button.setAttribute('aria-expanded', 'false');
      button.setAttribute('aria-label', 'فرعي مینو پرانیستل');
      button.innerHTML = '<span class="sw-menu-chevron" aria-hidden="true"></span>';
      link.insertAdjacentElement('afterend', button);
    });

    function openMenu() {
      if (!mobile.matches || isOpen) return;
      savedScroll = window.pageYOffset || document.documentElement.scrollTop || 0;
      document.body.style.setProperty('--sw-menu-scroll', '-' + savedScroll + 'px');
      document.body.classList.add('sw-menu-lock', 'menu-open', 'drawer-open');
      nav.classList.add('open', 'is-open', 'sw-menu-open');
      nav.setAttribute('aria-hidden', 'false');
      overlay.classList.add('on', 'is-visible', 'sw-visible');
      overlay.setAttribute('aria-hidden', 'false');
      burger.setAttribute('aria-expanded', 'true');
      isOpen = true;
      if (closeButton) closeButton.focus({ preventScroll: true });
    }
    function closeMenu(restoreFocus) {
      if (!isOpen && !nav.classList.contains('open') && !nav.classList.contains('is-open')) return;
      nav.classList.remove('open', 'is-open', 'sw-menu-open');
      nav.setAttribute('aria-hidden', 'true');
      overlay.classList.remove('on', 'is-visible', 'sw-visible');
      overlay.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('sw-menu-lock', 'menu-open', 'drawer-open');
      document.body.style.removeProperty('--sw-menu-scroll');
      burger.setAttribute('aria-expanded', 'false');
      isOpen = false;
      window.scrollTo(0, savedScroll);
      if (restoreFocus) burger.focus({ preventScroll: true });
    }
    burger.addEventListener('click', function (event) { event.preventDefault(); isOpen ? closeMenu(false) : openMenu(); });
    if (closeButton) closeButton.addEventListener('click', function (event) { event.preventDefault(); closeMenu(true); });
    overlay.addEventListener('click', function () { closeMenu(true); });

    nav.addEventListener('click', function (event) {
      var button = event.target.closest ? event.target.closest('.submenu-toggle, .sw-menu-subtoggle') : null;
      if (button) {
        event.preventDefault(); event.stopImmediatePropagation();
        var item = button.closest('.menu-item-has-children');
        if (item) setSubmenu(item, !(item.classList.contains('open') || item.classList.contains('is-open') || item.classList.contains('is-submenu-open')));
        return;
      }
      var parentLink = event.target.closest ? event.target.closest('.menu-item-has-children > a') : null;
      if (parentLink && mobile.matches) {
        var parentItem = parentLink.parentElement;
        if (hasSubmenu(parentItem)) {
          event.preventDefault(); event.stopImmediatePropagation();
          setSubmenu(parentItem, !(parentItem.classList.contains('open') || parentItem.classList.contains('is-open') || parentItem.classList.contains('is-submenu-open')));
        }
        return;
      }
      var ordinaryLink = event.target.closest ? event.target.closest('.menu a') : null;
      if (ordinaryLink && mobile.matches) closeMenu(false);
    }, true);

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        if (isOpen) closeMenu(true);
        Array.prototype.forEach.call(nav.querySelectorAll('.menu-item-has-children.open, .menu-item-has-children.is-open, .menu-item-has-children.is-submenu-open'), function (item) { setSubmenu(item, false); });
      }
    });
    function onViewportChange() { if (!mobile.matches && isOpen) closeMenu(false); }
    if (mobile.addEventListener) mobile.addEventListener('change', onViewportChange);
    else if (mobile.addListener) mobile.addListener(onViewportChange);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initSanayeeMenuRepair);
  else initSanayeeMenuRepair();
}());

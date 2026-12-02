document.addEventListener('DOMContentLoaded', function () {
  'use strict';
  var root=document.documentElement,body=document.body;
  var burger=document.querySelector('.burger'),nav=document.querySelector('.main-nav');
  var closeButton=document.querySelector('.nav-close'),backdrop=document.querySelector('.menu-backdrop');
  var mobileQuery=window.matchMedia('(max-width: 900px)');
  function closeMenu(){
    if(!nav||!burger)return;
    nav.classList.remove('is-open');body.classList.remove('menu-open');
    burger.setAttribute('aria-expanded','false');
    burger.setAttribute('aria-label',(window.sanayeeweeklyData||{}).menuOpen||'Open menu');
    if(backdrop)backdrop.classList.remove('is-visible');
  }
  function openMenu(){
    if(!nav||!burger||!mobileQuery.matches)return;
    nav.classList.add('is-open');body.classList.add('menu-open');
    burger.setAttribute('aria-expanded','true');
    burger.setAttribute('aria-label',(window.sanayeeweeklyData||{}).menuClose||'Close menu');
    if(backdrop)backdrop.classList.add('is-visible');
    var first=nav.querySelector('.menu>li>a');if(first)first.focus({preventScroll:true});
  }
  if(burger&&nav)burger.addEventListener('click',function(){nav.classList.contains('is-open')?closeMenu():openMenu();});
  if(closeButton)closeButton.addEventListener('click',closeMenu);
  if(backdrop)backdrop.addEventListener('click',closeMenu);
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeMenu();});
  if(nav){
    nav.querySelectorAll('.submenu-toggle').forEach(function(button){
      button.addEventListener('click',function(e){
        e.preventDefault();var item=button.closest('.menu-item-has-children');if(!item)return;
        var expanded=item.classList.toggle('is-submenu-open');
        button.setAttribute('aria-expanded',expanded?'true':'false');
      });
    });
    nav.querySelectorAll('a').forEach(function(link){
      link.addEventListener('click',function(){if(mobileQuery.matches&&!link.parentElement.classList.contains('menu-item-has-children'))closeMenu();});
    });
  }
  function viewportChanged(){if(!mobileQuery.matches)closeMenu();}
  if(mobileQuery.addEventListener)mobileQuery.addEventListener('change',viewportChanged);else mobileQuery.addListener(viewportChanged);
  document.querySelectorAll('.copy-link').forEach(function(button){
    button.addEventListener('click',function(){
      var url=button.getAttribute('data-url')||window.location.href;
      if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(url).then(function(){button.textContent=(window.sanayeeweeklyData||{}).copied||'Copied';}).catch(function(){window.prompt('Copy link',url);});}
      else window.prompt('Copy link',url);
    });
  });
  var toggle=document.querySelector('.theme-toggle');
  try{var saved=localStorage.getItem('sanayeeweekly-theme');if(saved==='dark'||saved==='light')root.setAttribute('data-theme',saved);}catch(e){}
  if(toggle){
    toggle.setAttribute('aria-pressed',root.getAttribute('data-theme')==='dark'?'true':'false');
    toggle.addEventListener('click',function(){
      var dark=root.getAttribute('data-theme')!=='dark';root.setAttribute('data-theme',dark?'dark':'light');
      toggle.setAttribute('aria-pressed',dark?'true':'false');
      try{localStorage.setItem('sanayeeweekly-theme',dark?'dark':'light');}catch(e){}
    });
  }
});
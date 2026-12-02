document.addEventListener('DOMContentLoaded',function(){
  var burger=document.querySelector('.burger'),nav=document.querySelector('.main-nav');
  if(burger&&nav){burger.addEventListener('click',function(){var open=nav.classList.toggle('open');burger.setAttribute('aria-expanded',open?'true':'false');});}
  document.querySelectorAll('.copy-link').forEach(function(btn){btn.addEventListener('click',function(){var url=btn.getAttribute('data-url')||location.href;if(navigator.clipboard){navigator.clipboard.writeText(url).then(function(){btn.textContent='کاپي شو';});}});});
  var toggle=document.querySelector('.theme-toggle');
  if(toggle){toggle.addEventListener('click',function(){document.body.classList.toggle('dark-mode');});}
});

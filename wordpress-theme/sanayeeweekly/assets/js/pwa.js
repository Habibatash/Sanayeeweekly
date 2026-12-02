if ('serviceWorker' in navigator && location.protocol === 'https:') {
  window.addEventListener('load', function () {
    navigator.serviceWorker.register('/wp-content/themes/sanayeeweekly/sw.js').catch(function () {});
  });
}

<div id="ios-pwa-banner" role="status" aria-live="polite">
  <img src="{{ asset('icons/icon-180.png') }}" alt="" width="34" height="34" style="border-radius:8px;flex-shrink:0">
  <div>
    <strong>Pasang di Layar Depan iPhone</strong><br>
    Ketuk tombol <strong>Share</strong> lalu pilih <strong>Add to Home Screen</strong>.
  </div>
  <button type="button" id="ios-pwa-close">Tutup</button>
</div>
<script>
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('/sw.js').catch(function () {});
    });
  }
  (function () {
    var ua = window.navigator.userAgent || '';
    var isIos = /iPhone|iPad|iPod/i.test(ua);
    var isSafari = /Safari/i.test(ua) && !/CriOS|FxiOS|EdgiOS/i.test(ua);
    var isStandalone = window.navigator.standalone === true || window.matchMedia('(display-mode: standalone)').matches;
    if (isIos && isSafari && !isStandalone && !localStorage.getItem('ios_pwa_dismissed')) {
      var banner = document.getElementById('ios-pwa-banner');
      if (banner) {
        banner.classList.add('show');
        var btn = document.getElementById('ios-pwa-close');
        if (btn) {
          btn.addEventListener('click', function () {
            banner.classList.remove('show');
            localStorage.setItem('ios_pwa_dismissed', '1');
          });
        }
      }
    }
  })();
</script>

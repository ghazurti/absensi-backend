<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<meta name="theme-color" content="#3949ab">
<meta name="mobile-web-app-capable" content="yes">

<!-- Konfigurasi PWA khusus iPhone / iPad (iOS Safari) -->
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Absensi RSUD">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/icon-180.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192.png') }}">
<style>
  @supports (padding-top: env(safe-area-inset-top)) {
    body {
      padding-top: env(safe-area-inset-top);
      padding-bottom: env(safe-area-inset-bottom);
    }
  }
  #ios-pwa-banner {
    display: none;
    position: fixed;
    left: 12px;
    right: 12px;
    bottom: calc(12px + env(safe-area-inset-bottom, 0px));
    z-index: 9999;
    background: #1e293b;
    color: #fff;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .25);
    font-size: 13px;
    line-height: 1.4;
    align-items: center;
    gap: 10px;
  }
  #ios-pwa-banner.show { display: flex; }
  #ios-pwa-banner button {
    margin-left: auto;
    background: rgba(255, 255, 255, .16);
    border: 0;
    color: #fff;
    border-radius: 8px;
    padding: 4px 10px;
    font-size: 12px;
    cursor: pointer;
    flex-shrink: 0;
  }
</style>

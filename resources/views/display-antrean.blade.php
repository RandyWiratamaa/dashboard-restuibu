<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f8f7">
    <title>Display Informasi — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/display.css') }}?v=16">
</head>
<body>
<div class="display-shell">
    <main class="dashboard-grid">
        <section class="queue-column" aria-label="Informasi antrean">
            <h1 class="queue-hospital-name">RS RESTU IBU</h1>
            <article class="queue-card">
                <header class="queue-card-head teal-head"><div class="head-title"><span class="small-icon"><svg viewBox="0 0 24 24"><path d="M5 5h14v14H5zM9 9h6M9 12h6M9 15h3"/></svg></span><h2>NOMOR ANTREAN</h2></div><span class="recall" aria-label="Panggil ulang"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.7-2L20 9M4 15l2.7 2a7 7 0 0 0 11.7-2"/></svg></span></header>
                <div class="queue-card-body"><p class="service-label">SEDANG DILAYANI</p><div class="queue-number">A-015</div><div class="counter-line"><span class="status-dot"></span>Silakan menuju loket pelayanan</div></div>
            </article>
            <article class="queue-card customer-card">
                <header class="queue-card-head navy-head"><div class="head-title"><span class="small-icon"><svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H3v4h4v-5H4zm16 0h1v4h-4v-5h3M17 19c-1 1-2.5 1.5-5 1.5"/></svg></span><h2>CUSTOMER SERVICE</h2></div><span class="recall" aria-label="Panggil ulang"><svg viewBox="0 0 24 24"><path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.7-2L20 9M4 15l2.7 2a7 7 0 0 0 11.7-2"/></svg></span></header>
                <div class="queue-card-body"><p class="service-label">LAYANAN INFORMASI &amp; BPJS</p><div class="queue-number">CS-004</div><div class="counter-line"><span class="status-dot navy-dot"></span>Silakan menuju meja informasi</div></div>
            </article>
        </section>

        <section class="promo-panel panel" aria-label="Promosi rumah sakit">
            <div class="promo-slides" id="promo-slides" aria-live="polite"></div>
            <div class="slide-indicators" id="slide-indicators" aria-label="Pilih foto promosi"></div>
        </section>

        <section class="media-panel panel" aria-label="Video informasi">
            <div class="video-screen" id="video-screen"><video id="education-video" autoplay loop playsinline preload="auto" aria-label="Video edukasi dan informasi rumah sakit"></video><button class="video-toggle" id="video-toggle" type="button" aria-label="Putar video" title="Putar video"><svg class="play-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m8 5 12 7-12 7z"/></svg><svg class="pause-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5h3v14H8zM15 5h3v14h-3z"/></svg></button></div>
        </section>
    </main>

    <footer class="info-footer" aria-label="Informasi rumah sakit">
        <div class="ticker-viewport"><div class="ticker-track" id="news-ticker"></div></div>
    </footer>
</div>
<script>window.DISPLAY_ASSET_BASE = @json(asset('assets') . '/');</script>
<script src="{{ asset('assets/js/display.js') }}?v=8" defer></script>
</body>
</html>

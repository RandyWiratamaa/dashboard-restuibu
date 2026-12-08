<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f8f7">
    <title>Dashboard Utama — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v=5">
</head>
<body>
<main class="dashboard-page">
    <header class="site-header">
        <a class="brand" href="/" aria-label="Dashboard Utama RS Restu Ibu">
            <span class="brand-logo" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M18 5h12v13h13v12H30v13H18V30H5V18h13z"/></svg></span>
            <span class="brand-copy"><span class="brand-label">RUMAH SAKIT UMUM</span><strong>RS RESTU IBU</strong><span class="tagline">Melayani Dengan Kasih &amp; Sepenuh Hati</span></span>
        </a>
        <span class="header-note"><span class="online-dot"></span>Portal Informasi Rumah Sakit</span>
    </header>

    <section class="welcome">
        <span class="eyebrow">SISTEM INFORMASI RUMAH SAKIT</span>
        <h1>Selamat Datang di Sistem Informasi<br class="desktop-break"> RS RESTU IBU</h1>
        <p>Pilih layanan yang ingin Anda buka.</p>
    </section>

    <section class="apps" aria-labelledby="apps-heading">
        <div class="section-heading"><div><h2 id="apps-heading">Aplikasi</h2><p>Akses cepat ke layanan rumah sakit</p></div><span class="app-count">5 APLIKASI</span></div>
        <div class="app-grid">
            <a class="app-card" href="{{ url('/display-antrean') }}">
                <span class="app-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4m-5-8 3-3 2 2 4-4m-1 0h3v3"/></svg></span>
                <span class="app-copy"><strong>Display Antrean</strong><span>Tampilkan informasi nomor antrean, promosi, dan media edukasi rumah sakit.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </a>
            <a class="app-card" href="{{ url('/antrianpoli') }}">
                <span class="app-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h16M4 12h16M4 19h16"/><circle cx="7" cy="5" r="1"/><circle cx="7" cy="12" r="1"/><circle cx="7" cy="19" r="1"/></svg></span>
                <span class="app-copy"><strong>Antrian Poli</strong><span>Akses dashboard antrean untuk layanan poliklinik.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </a>
            <a class="app-card" href="{{ url('/pemanggil/poliklinik') }}">
                <span class="app-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 10v4h4l5 4V6l-5 4H4z"/><path d="M17 9a4 4 0 0 1 0 6m2-9a8 8 0 0 1 0 12"/></svg></span>
                <span class="app-copy"><strong>Pemanggil Antrean Poliklinik</strong><span>Panel petugas untuk memanggil antrean pasien poliklinik.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </a>
            <a class="app-card" href="{{ url('/pemanggil/administrasi') }}">
                <span class="app-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5m-5 3h8"/></svg></span>
                <span class="app-copy"><strong>Pemanggil Antrean Administrasi</strong><span>Panel petugas untuk memanggil antrean administrasi.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </a>
            <a class="app-card" href="{{ url('/jadwaloperasi') }}">
                <span class="app-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h3m-3 3h7"/></svg></span>
                <span class="app-copy"><strong>Jadwal dan Ketersediaan Ruangan</strong><span>Lihat jadwal operasi, dokter operator, dan ruang operasi.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
            </a>
        </div>
    </section>

    <footer class="page-footer"><span><b>RS RESTU IBU</b><span class="footer-separator">·</span> Sistem Informasi Rumah Sakit</span><span>© <span id="year"></span> RS Restu Ibu</span></footer>
</main>
<script>document.getElementById('year').textContent = new Date().getFullYear();</script>
</body>
</html>

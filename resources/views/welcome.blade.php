<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f8f7">
    <title>Dashboard Utama — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v=6">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0">
</head>
<body>
<main class="dashboard-page">
    <header class="site-header">
        <a class="brand" href="/" aria-label="Dashboard Utama RS Restu Ibu">
            <span class="brand-logo" aria-hidden="true"><span class="material-symbols-rounded">medical_services</span></span>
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
                <span class="app-icon" aria-hidden="true"><span class="material-symbols-rounded">live_tv</span></span>
                <span class="app-copy"><strong>Display Antrean</strong><span>Tampilkan informasi nomor antrean, promosi, dan media edukasi rumah sakit.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><span class="material-symbols-rounded">arrow_forward</span></span>
            </a>
            <a class="app-card" href="{{ url('/antrianpoli') }}">
                <span class="app-icon" aria-hidden="true"><span class="material-symbols-rounded">format_list_numbered</span></span>
                <span class="app-copy"><strong>Antrian Poli</strong><span>Akses dashboard antrean untuk layanan poliklinik.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><span class="material-symbols-rounded">arrow_forward</span></span>
            </a>
            <a class="app-card" href="{{ url('/pemanggil/poliklinik') }}">
                <span class="app-icon" aria-hidden="true"><span class="material-symbols-rounded">record_voice_over</span></span>
                <span class="app-copy"><strong>Pemanggil Antrean Poliklinik</strong><span>Panel petugas untuk memanggil antrean pasien poliklinik.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><span class="material-symbols-rounded">arrow_forward</span></span>
            </a>
            <a class="app-card" href="{{ url('/pemanggil/administrasi') }}">
                <span class="app-icon" aria-hidden="true"><span class="material-symbols-rounded">clinical_notes</span></span>
                <span class="app-copy"><strong>Pemanggil Antrean Administrasi</strong><span>Panel petugas untuk memanggil antrean administrasi.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><span class="material-symbols-rounded">arrow_forward</span></span>
            </a>
            <a class="app-card" href="{{ url('/jadwaloperasi') }}">
                <span class="app-icon" aria-hidden="true"><span class="material-symbols-rounded">event_available</span></span>
                <span class="app-copy"><strong>Jadwal dan Ketersediaan Ruangan</strong><span>Lihat jadwal operasi, dokter operator, dan ruang operasi.</span><small>BUKA APLIKASI <b>↗</b></small></span>
                <span class="app-arrow" aria-hidden="true"><span class="material-symbols-rounded">arrow_forward</span></span>
            </a>
        </div>
    </section>

    <footer class="page-footer"><span><b>RS RESTU IBU</b><span class="footer-separator">·</span> Sistem Informasi Rumah Sakit</span><span>© <span id="year"></span> RS Restu Ibu</span></footer>
</main>
<script>document.getElementById('year').textContent = new Date().getFullYear();</script>
</body>
</html>

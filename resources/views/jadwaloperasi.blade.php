<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f8f7">
    <title>Jadwal Layanan — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/jadwaloperasi.css') }}?v=11">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0">
</head>
<body>
<main class="schedule-shell">
    <header class="schedule-header">
        <a class="brand" href="{{ url('/') }}" aria-label="Kembali ke Dashboard Utama">
            <span class="brand-logo" aria-hidden="true"><span class="material-symbols-rounded">medical_services</span></span>
            <span class="brand-copy"><strong>RS RESTU IBU</strong><small>Sistem Informasi Rumah Sakit</small></span>
        </a>
    </header>

    <section class="schedule-intro">
        <div><span class="eyebrow">LAYANAN RUMAH SAKIT</span><h1>Jadwal Layanan</h1><p>Jadwal operasi dan praktik dokter hari ini.</p></div>
        <div class="date-chip"><span class="date-dot"></span>{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}</div>
    </section>

    <section class="schedule-grid" aria-label="Jadwal layanan rumah sakit">
        <article class="schedule-panel operations-panel" aria-label="Tabel jadwal operasi">
            <div class="table-heading"><div><span class="panel-kicker">KAMAR OPERASI</span><h2>Jadwal Operasi</h2><p>{{ number_format($operations->count(), 0, ',', '.') }} data jadwal</p></div><span class="schedule-count">{{ number_format($operations->count(), 0, ',', '.') }} OPERASI</span></div>
            <div class="table-wrap">
                <table class="operations-table">
                    <thead><tr><th>Nama Pasien</th><th>Tanggal Operasi</th><th>Nama Ruang Operasi</th></tr></thead>
                    <tbody>
                        @forelse ($operations as $operation)
                            <tr><td class="patient-name">{{ $operation->nm_pasien }}</td><td class="date-cell">{{ $operation->tanggal }}</td><td>{{ $operation->nm_ruang_ok }}</td></tr>
                        @empty
                            <tr><td class="empty-state" colspan="3">Belum ada jadwal operasi untuk hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="schedule-panel doctors-panel" aria-label="Tabel jadwal dokter">
            <div class="table-heading"><div><span class="panel-kicker">POLIKLINIK</span><h2>Jadwal Dokter</h2><p>Jadwal praktik hari ini</p></div><span class="schedule-count">{{ number_format($doctors->count(), 0, ',', '.') }} DOKTER</span></div>
            <div class="table-wrap">
                <table class="doctors-table">
                    <thead><tr><th>Nama Dokter</th><th>Nama Poliklinik</th><th>Jam Mulai</th><th>Jam Selesai</th></tr></thead>
                    <tbody>
                        @forelse ($doctors as $doctor)
                            <tr><td class="patient-name">{{ $doctor->nm_dokter }}</td><td>{{ $doctor->nm_poli }}</td><td class="doctor-time">{{ $doctor->jam_mulai }}</td><td class="doctor-time">{{ $doctor->jam_selesai }}</td></tr>
                        @empty
                            <tr><td class="empty-state" colspan="4">Belum ada jadwal dokter untuk hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <footer class="schedule-footer"><span class="footer-mark">+</span><span><strong>RS RESTU IBU</strong><small>Melayani Dengan Kasih &amp; Sepenuh Hati</small></span><span class="sample-note">Informasi kamar berasal dari database.</span></footer>

    <section class="room-ticker" aria-label="Informasi harga dan ketersediaan kamar">
        <div class="ticker-label"><span class="ticker-pulse"></span>INFO KAMAR</div>
        <div class="ticker-viewport">
            <div class="ticker-track">
                @if ($rooms->isNotEmpty())
                    <div class="ticker-group">
                        @foreach ($rooms as $room)
                            <span class="room-item"><strong>{{ $room->kelas }}</strong><span>Jumlah Kamar: {{ number_format($room->jumlah_kamar, 0, ',', '.') }}</span><b>Tersedia: {{ number_format($room->tersedia, 0, ',', '.') }}</b><i>Harga {{ $room->harga }}</i></span>
                        @endforeach
                    </div>
                    <div class="ticker-group" aria-hidden="true">
                        @foreach ($rooms as $room)
                            <span class="room-item"><strong>{{ $room->kelas }}</strong><span>Jumlah Kamar: {{ number_format($room->jumlah_kamar, 0, ',', '.') }}</span><b>Tersedia: {{ number_format($room->tersedia, 0, ',', '.') }}</b><i>Harga {{ $room->harga }}</i></span>
                        @endforeach
                    </div>
                @else
                    <div class="ticker-group"><span class="room-item">Belum ada data kamar aktif.</span></div>
                @endif
            </div>
        </div>
        <span class="room-source-label">STATUS AKTIF</span>
    </section>
</main>
<script src="{{ asset('assets/js/jadwaloperasi.js') }}?v=5" defer></script>
</body>
</html>

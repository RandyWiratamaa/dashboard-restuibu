<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#eaf5ed">
    <title>Pemanggil {{ $service['name'] }} — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/pemanggil.css') }}?v=2">
</head>
<body>
<main class="caller-dashboard" data-caller-dashboard
    data-service-code="{{ $serviceCode }}"
    data-service-name="{{ $service['name'] }}"
    data-status-url="{{ $statusUrl }}"
    data-publish-url="{{ $publishUrl }}">
    <header class="caller-header">
        <a href="{{ url('/') }}" class="back-link">← Dashboard utama</a>
        <span class="eyebrow">PANEL PETUGAS</span>
        <h1>Pemanggil Antrean {{ $service['name'] }}</h1>
        <p>Nomor antrean yang dipanggil berasal dari data registrasi layanan hari ini.</p>
    </header>

    <section class="caller-content">
        <article class="current-panel" aria-live="polite">
            <span class="section-label">SEDANG DIPANGGIL</span>
            <strong class="current-number" id="current-number">{{ $snapshot['current_number'] ?? '—' }}</strong>
            <strong class="current-patient" id="current-patient"></strong>
            <span class="current-clinic" id="current-clinic"></span>
            <span class="current-time" id="current-time">Belum ada nomor dipanggil</span>
            <div class="call-actions">
                <button class="call-next-button" id="call-next" type="button" @disabled(count($snapshot['tickets']) === 0)>
                    Panggil Berikutnya
                </button>
                <button class="recall-button" id="recall-current" type="button" disabled>
                    Panggil Ulang
                </button>
            </div>
            <p class="caller-status" id="caller-status" role="status" aria-live="polite">Siap memanggil antrean.</p>
        </article>

        <aside class="waiting-panel">
            <div class="waiting-heading">
                <div><span class="section-label">ANTREAN MENUNGGU</span><h2 id="waiting-count">{{ count($snapshot['tickets']) }} nomor</h2></div>
                <span class="live-indicator"><i></i>Langsung</span>
            </div>
            <ol class="waiting-list" id="waiting-list">
                @forelse ($snapshot['tickets'] as $ticket)
                    <li>{{ is_array($ticket) ? $ticket['number'] : $ticket }}</li>
                @empty
                    <li class="empty-state">Belum ada antrean menunggu.</li>
                @endforelse
            </ol>
            <p class="refresh-note">Daftar diperbarui otomatis.</p>
        </aside>
    </section>
</main>
<script src="{{ asset('assets/js/pemanggil.js') }}?v=12" defer></script>
</body>
</html>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#A0D6B4">
    <title>Antrian Poli — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/antrianpoli.css') }}?v=7">
</head>
<body>

<main class="queue-dashboard">
    <header class="queue-header">
        <a class="hospital-identity" href="{{ url('/') }}" aria-label="Kembali ke Dashboard Utama">
            <span class="hospital-logo" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M18 5h12v13h13v12H30v13H18V30H5V18h13z"/></svg></span>
            <span class="hospital-name"><strong>RS RESTU IBU</strong><span>Sistem Informasi Antrean Terpadu</span></span>
        </a>
        <div class="header-right">
            <div class="datetime" aria-label="Tanggal dan waktu WIB"><time id="poli-clock">--:--:--</time><span id="poli-date">Memuat tanggal…</span></div>
        </div>
    </header>

    <section class="welcome-row">
        <div><span class="eyebrow">PANTAUAN LAYANAN</span><h1>Antrean Poliklinik</h1><p>Informasi antrean layanan rumah sakit hari ini.</p></div>
        <div class="connection-state is-connected"><span></span>Layanan antrean siap</div>
    </section>

    <section class="service-grid" aria-label="Daftar antrean layanan">
        @foreach ($serviceCards as $service)
            <article class="service-card service-{{ strtolower($service['code']) }}">
                <div class="service-topline">
                    <span class="service-icon" aria-hidden="true">
                        @if (($service['icon'] ?? '') === 'cashier')
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18m-13 5h3m3 0h2"/></svg>
                        @elseif (($service['icon'] ?? '') === 'pharmacy')
                            <svg viewBox="0 0 24 24"><path d="M10.5 3.5a5 5 0 0 1 7.1 7.1l-7 7.1a5 5 0 0 1-7.1-7.1z"/><path d="m7 7 7 7"/><path d="M14 3h7v7"/></svg>
                        @else
                            <svg viewBox="0 0 24 24"><path d="M6 4v5a6 6 0 0 0 12 0V4M4 4h4m8 0h4M12 15v2a4 4 0 0 0 8 0v-1"/><circle cx="20" cy="14" r="1"/></svg>
                        @endif
                    </span>
                    <span class="service-status {{ !empty($service['status']) ? 'is-live' : 'is-pending' }}">
                        <i></i>{{ $service['status'] ?? 'DATA BELUM TERSEDIA' }}
                    </span>
                </div>
                <h2>{{ $service['name'] }}</h2>
                <p class="service-description">{{ $service['description'] }}</p>

                <div class="queue-number-panel">
                    <span class="queue-label">NOMOR ANTREAN</span>
                    <strong>{{ $service['number'] ?? (($service['code'] ?? '') . '—') }}</strong>
                    @if (empty($service['number']))<small>Belum ada nomor terbit hari ini</small>@endif
                </div>

                @if ($service['code'] === 'P')
                    <button class="take-ticket-button" type="button" data-open-registration data-service-code="{{ $service['code'] }}" data-service-name="{{ $service['name'] }}">Registrasi Pasien</button>
                @else
                    <form class="ticket-form" method="POST" action="{{ route('antrianpoli.issue', ['code' => $service['code']]) }}">
                        @csrf
                        <button class="take-ticket-button" type="submit">Ambil &amp; Cetak Nomor</button>
                    </form>
                @endif

                <div class="service-metrics">
                    <div><span class="metric-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2m3-9a3 3 0 0 0 0-6m3 15v-2a6 6 0 0 0-3-5"/></svg></span><span class="metric-copy"><small>NOMOR TERBIT HARI INI</small><strong>{{ $service['issued'] }} nomor</strong></span></div>
                </div>
            </article>
        @endforeach
    </section>

    <dialog class="registration-modal" id="registration-modal" data-reopen="{{ $errors->any() ? 'true' : 'false' }}">
        <form class="registration-form" method="POST" action="{{ route('antrianpoli.register') }}">
            @csrf
            <button class="modal-close" type="button" aria-label="Tutup formulir" data-close-registration>&times;</button>
            <span class="eyebrow">REGISTRASI KUNJUNGAN</span>
            <h2 id="registration-title">Registrasi Pasien</h2>
            <p class="modal-service-name" id="registration-service-name"></p>
            <input type="hidden" name="service_code" id="registration-service-code" value="{{ old('service_code') }}">

            <label for="no-rkm-medis">No. Rekam Medis</label>
            <div class="record-number-row">
                <input id="no-rkm-medis" name="no_rkm_medis" type="text" inputmode="none" maxlength="15" value="{{ old('no_rkm_medis') }}" required autocomplete="off">
                <button class="check-record-button" type="button" id="check-medical-record" data-check-url="{{ route('antrianpoli.check-medical-record') }}">Cek No. RM</button>
            </div>
            <p class="record-check-status" id="record-check-status" role="status" aria-live="polite"></p>
            <div class="touch-numpad" aria-label="Numpad nomor rekam medis">
                @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $digit)
                    <button type="button" data-numpad-digit="{{ $digit }}" aria-label="Angka {{ $digit }}">{{ $digit }}</button>
                @endforeach
                <button type="button" class="numpad-action" data-numpad-action="clear">Hapus</button>
                <button type="button" data-numpad-digit="0" aria-label="Angka 0">0</button>
                <button type="button" class="numpad-action" data-numpad-action="backspace" aria-label="Hapus satu angka">⌫</button>
            </div>
            @error('no_rkm_medis')<small class="field-error">{{ $message }}</small>@enderror

            <label for="kd-poli">Poliklinik tujuan</label>
            <select id="kd-poli" name="kd_poli" required>
                <option value="">Pilih poliklinik</option>
                @foreach ($polyclinics as $polyclinic)
                    <option value="{{ $polyclinic->kd_poli }}" @selected(old('kd_poli') === $polyclinic->kd_poli)>{{ $polyclinic->nm_poli }}</option>
                @endforeach
            </select>
            @error('kd_poli')<small class="field-error">{{ $message }}</small>@enderror

            <label for="kd-dokter">Dokter dengan jadwal hari ini</label>
            <select id="kd-dokter" name="kd_dokter" required>
                <option value="">Pilih poliklinik terlebih dahulu</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->kd_dokter }}" data-poli="{{ $doctor->kd_poli }}" data-name="{{ $doctor->nm_dokter }}" data-start="{{ $doctor->jam_mulai }}" data-end="{{ $doctor->jam_selesai }}" @selected(old('kd_dokter') === $doctor->kd_dokter)>{{ $doctor->nm_dokter }} ({{ substr($doctor->jam_mulai, 0, 5) }}–{{ substr($doctor->jam_selesai, 0, 5) }})</option>
                @endforeach
            </select>
            @error('kd_dokter')<small class="field-error">{{ $message }}</small>@enderror

            @error('service_code')<small class="field-error">{{ $message }}</small>@enderror
            <button class="submit-registration" type="submit">Daftarkan &amp; Cetak Antrean</button>
        </form>
    </dialog>

    <footer class="queue-footer"><span class="footer-hospital-mark">+</span><span><strong>RS RESTU IBU</strong><small>Sistem Informasi Antrean Terpadu</small></span><span class="footer-note">Nomor antrean direset otomatis setiap hari.</span><a href="{{ url('/') }}">Dashboard Utama <b>↗</b></a></footer>
</main>
<script src="{{ asset('assets/js/antrianpoli.js') }}?v=3" defer></script>
</body>
</html>

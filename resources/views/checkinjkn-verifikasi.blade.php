<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f8f7">
    <title>Verifikasi JKN — RS Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('assets/css/checkinjkn.css') }}?v=3">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0">
</head>
<body>
<main class="jkn-page">
    <header class="jkn-header">
        <a class="jkn-brand" href="{{ route('antrianpoli') }}">
            <span class="material-symbols-rounded" aria-hidden="true">medical_services</span>
            <span><strong>RS RESTU IBU</strong><small>Sistem Informasi Antrean Terpadu</small></span>
        </a>
        <a class="jkn-back" href="{{ route('antrianpoli') }}"><span class="material-symbols-rounded" aria-hidden="true">arrow_back</span> Kembali</a>
    </header>

    <section class="jkn-intro">
        <span class="jkn-eyebrow">CHECK-IN MOBILE JKN</span>
        <h1>Verifikasi FRISTA</h1>
        <p>Pastikan data kunjungan benar, lalu selesaikan verifikasi wajah sebelum penerbitan SEP.</p>
    </section>

    <section class="jkn-content">
        <article class="jkn-panel visit-panel">
            <div class="panel-heading">
                <span class="material-symbols-rounded" aria-hidden="true">assignment_ind</span>
                <div><h2>Data Kunjungan</h2><p>Data antrean Mobile JKN hari ini</p></div>
            </div>
            <dl class="visit-details">
                <div><dt>Nama pasien</dt><dd>{{ $visit->nm_pasien ?? '—' }}</dd></div>
                <div><dt>Nomor kartu JKN</dt><dd>•••••••••{{ substr($visit->nomorkartu, -4) }}</dd></div>
                <div><dt>Tanggal kunjungan</dt><dd>{{ \Carbon\Carbon::parse($visit->tanggalperiksa)->locale('id')->translatedFormat('l, j F Y') }}</dd></div>
                <div><dt>Poliklinik</dt><dd>{{ $visit->nm_poli_bpjs ?? $visit->kodepoli }}</dd></div>
                <div><dt>Dokter</dt><dd>{{ $visit->nm_dokter_bpjs ?? $visit->kodedokter }}</dd></div>
                <div><dt>Nomor antrean</dt><dd>{{ $visit->nomorantrean ?: $visit->angkaantrean ?: '—' }}</dd></div>
            </dl>
        </article>

        <article class="jkn-panel verification-panel">
            <div class="step-number">1</div>
            <div class="panel-heading"><span class="material-symbols-rounded" aria-hidden="true">face</span><div><h2>Verifikasi wajah FRISTA</h2><p>Gunakan aplikasi FRISTA pada perangkat verifikasi rumah sakit.</p></div></div>
            <ol class="frista-steps">
                <li>Pastikan pasien yang hadir sesuai dengan data kunjungan di atas.</li>
                <li>Lakukan pemindaian wajah pasien melalui aplikasi FRISTA.</li>
                <li>Setelah aplikasi FRISTA menyatakan verifikasi berhasil, konfirmasikan di bawah.</li>
            </ol>
            <a class="confirm-frista" href="frista://open"><span class="material-symbols-rounded" aria-hidden="true">open_in_new</span>Buka aplikasi FRISTA di komputer ini</a>
            <a class="frista-setup-link" href="{{ asset('frista-protocol.reg') }}" download>Atur launcher FRISTA pada komputer ini</a>
            @unless ($fristaVerified)
                <p class="frista-launch-note">Selesaikan pemindaian di aplikasi FRISTA. Setelah berhasil, kembali ke halaman ini untuk melanjutkan.</p>
                <form method="POST" action="{{ route('checkinjkn.confirm-frista') }}">
                    @csrf
                    <button class="confirm-frista confirm-frista-secondary" type="submit"><span class="material-symbols-rounded" aria-hidden="true">check_circle</span>Konfirmasi FRISTA berhasil</button>
                </form>
            @endunless
        </article>

        <article class="jkn-panel sep-panel {{ $fristaVerified ? 'is-ready' : '' }}">
            <div class="step-number">2</div>
            <div class="panel-heading"><span class="material-symbols-rounded" aria-hidden="true">description</span><div><h2>Surat Eligibilitas Peserta (SEP)</h2><p>SEP diterbitkan setelah verifikasi FRISTA berhasil.</p></div></div>
            @if ($fristaVerified)
                <p class="sep-notice">Verifikasi FRISTA sudah dikonfirmasi. Penerbitan dan cetak SEP resmi memerlukan integrasi VClaim BPJS yang belum tersedia.</p>
            @else
                <p class="sep-notice">Selesaikan verifikasi FRISTA terlebih dahulu.</p>
            @endif
            <button class="print-sep" type="button" disabled aria-disabled="true"><span class="material-symbols-rounded" aria-hidden="true">print</span>Cetak SEP</button>
        </article>
    </section>

    <footer class="jkn-footer">RS RESTU IBU <span>•</span> Layanan Check-in Mobile JKN</footer>
</main>
</body>
</html>

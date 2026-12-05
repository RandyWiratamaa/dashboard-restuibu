<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Antrean — RS Restu Ibu</title>
    <style>
        @page { size: 72mm auto; margin: 4mm; }
        * { box-sizing: border-box; }
        body { width: 72mm; margin: 0 auto; padding: 8mm 3mm; color: #193d35; font: 14px Arial, sans-serif; text-align: center; }
        .hospital { font-size: 15px; font-weight: 700; letter-spacing: .04em; }
        .service { margin-top: 8mm; font-size: 16px; font-weight: 700; }
        .number { margin: 5mm 0; font-size: 48px; font-weight: 800; }
        .details { color: #52635e; font-size: 12px; line-height: 1.6; }
        .error { margin-top: 12mm; color: #a52c2c; font-weight: 700; }
        .manual-print { margin-top: 8mm; padding: 8px 14px; }
        .back-link { display: block; margin-top: 8mm; color: #276f6b; font-size: 12px; }
        @media print { .manual-print, .back-link { display: none; } }
    </style>
</head>
<body>
    <div class="hospital">RS RESTU IBU PADANG</div>
    @if ($error)
        <p class="error">{{ $error }}</p>
    @else
        <div class="service">{{ $service['name'] }}</div>
        <div class="number">{{ $number }}</div>
        @if (!empty($patient))
            <div class="details">{{ $patient->nm_pasien }}<br>No. RM: {{ $patient->no_rkm_medis }}<br>No. Rawat: {{ $no_rawat }}<br>No. Registrasi: {{ $no_reg }}</div>
        @endif
        <div class="details">Tanggal: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}<br>Waktu: {{ $time }} WIB</div>
    @endif
    <button class="manual-print" type="button" onclick="window.print()">Cetak Ulang</button>
    <a class="back-link" href="{{ route('antrianpoli') }}">Kembali ke antrean</a>
    <script>
        window.addEventListener('load', function () {
            if (!{{ $error ? 'true' : 'false' }}) {
                window.addEventListener('afterprint', function () {
                    window.location.replace(@json(route('antrianpoli')));
                });
                window.print();
            }
        });
    </script>
</body>
</html>

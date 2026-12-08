<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function jadwal_operasi()
    {
        $weekday = [
            1 => 'SENIN',
            2 => 'SELASA',
            3 => 'RABU',
            4 => 'KAMIS',
            5 => 'JUMAT',
            6 => 'SABTU',
            7 => 'AKHAD',
        ][now('Asia/Jakarta')->dayOfWeekIso];

        $operations = DB::table('booking_operasi')
            ->join('reg_periksa', 'booking_operasi.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('ruang_ok', 'booking_operasi.kd_ruang_ok', '=', 'ruang_ok.kd_ruang_ok')
            ->whereDate('booking_operasi.tanggal', now('Asia/Jakarta')->toDateString())
            ->select('pasien.nm_pasien', 'booking_operasi.tanggal', 'ruang_ok.nm_ruang_ok')
            ->orderBy('booking_operasi.tanggal')
            ->get();

        $doctors = DB::table('jadwal')
            ->join('dokter', 'jadwal.kd_dokter', '=', 'dokter.kd_dokter')
            ->join('poliklinik', 'jadwal.kd_poli', '=', 'poliklinik.kd_poli')
            ->where('jadwal.hari_kerja', $weekday)
            ->select('dokter.nm_dokter', 'poliklinik.nm_poli', 'jadwal.jam_mulai', 'jadwal.jam_selesai')
            ->orderBy('jadwal.jam_mulai')
            ->get();

        $roomRows = DB::table('kamar')
            ->where('statusdata', '1')
            ->whereNotNull('kelas')
            ->whereRaw("TRIM(kelas) <> ''")
            ->get(['kelas', 'status', 'trf_kamar']);

        $rooms = $roomRows
            ->groupBy('kelas')
            ->map(function ($classRooms, $class) {
                $tariffs = $classRooms->pluck('trf_kamar')
                    ->filter(fn ($tariff) => $tariff !== null)
                    ->unique()
                    ->sort()
                    ->values();

                if ($tariffs->isEmpty()) {
                    $tariffs->push('');
                }

                return (object) [
                    'kelas' => $class,
                    'jumlah_kamar' => $classRooms->count(),
                    'tersedia' => $classRooms->filter(fn ($room) => strtoupper((string) $room->status) === 'KOSONG')->count(),
                    'harga' => $tariffs
                        ->map(fn ($tariff) => 'Rp' . number_format((int) $tariff, 0, ',', '.'))
                        ->implode(' / '),
                ];
            })
            ->sortBy('kelas')
            ->values();

        return view('jadwaloperasi', compact('operations', 'doctors', 'rooms'));
    }
}

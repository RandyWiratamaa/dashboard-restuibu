<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QueueTicketController extends Controller
{
    private const WEEKDAYS = [
        1 => 'SENIN',
        2 => 'SELASA',
        3 => 'RABU',
        4 => 'KAMIS',
        5 => 'JUMAT',
        6 => 'SABTU',
        7 => 'AKHAD',
    ];

    private const SERVICES = [
        'P' => [
            'name' => 'Poliklinik',
            'description' => 'Antrean pemeriksaan poliklinik',
            'icon' => 'medical',
        ],
        'A' => [
            'name' => 'Administrasi',
            'description' => 'Antrean Administrasi dan Pendaftaran',
            'icon' => 'hospital',
        ],

    ];

    public function index()
    {
        $now = now('Asia/Jakarta');
        $today = $now->toDateString();
        $issuedTickets = DB::table('antriloketcetak')
            ->where('tanggal', $today)
            ->orderBy('jam')
            ->orderBy('nomor')
            ->get(['nomor']);
        $polyclinicTickets = DB::table('antripoli')
            ->where('antripoli.no_rawat', 'like', str_replace('-', '/', $today).'/%')
            ->orderBy('antripoli.no_rawat')
            ->get(['antripoli.no_rawat'])
            ->values()
            ->map(fn ($ticket, $index) => (object) [
                'nomor' => sprintf('P-%02d', $index + 1),
            ]);

        $serviceCards = collect(self::SERVICES)->map(function ($service, $code) use ($issuedTickets, $polyclinicTickets) {
            $tickets = $code === 'P'
                ? $polyclinicTickets
                : $issuedTickets->filter(function ($ticket) use ($code) {
                    return preg_match('/^'.preg_quote($code, '/').'-\d{2}$/', $ticket->nomor) === 1;
                });

            return array_merge($service, [
                'code' => $code,
                'status' => 'LAYANAN AKTIF',
                'number' => $tickets->last()->nomor ?? null,
                'issued' => $tickets->count(),
            ]);
        })->values();

        $weekday = self::WEEKDAYS[$now->dayOfWeekIso];
        $polyclinics = DB::table('poliklinik')
            ->where('status', '1')
            ->orderBy('nm_poli')
            ->get(['kd_poli', 'nm_poli']);
        $doctors = DB::table('jadwal')
            ->join('dokter', 'jadwal.kd_dokter', '=', 'dokter.kd_dokter')
            ->join('poliklinik', 'jadwal.kd_poli', '=', 'poliklinik.kd_poli')
            ->where('jadwal.hari_kerja', $weekday)
            ->where('dokter.status', '1')
            ->where('poliklinik.status', '1')
            ->orderBy('poliklinik.nm_poli')
            ->orderBy('dokter.nm_dokter')
            ->orderBy('jadwal.jam_mulai')
            ->get([
                'jadwal.kd_poli',
                'dokter.kd_dokter',
                'dokter.nm_dokter',
                'jadwal.jam_mulai',
                'jadwal.jam_selesai',
            ]);

        return view('antrianpoli', compact('serviceCards', 'polyclinics', 'doctors'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'service_code' => 'required|in:P',
            'no_rkm_medis' => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/', 'exists:pasien,no_rkm_medis'],
            'kd_poli' => 'required|string|max:5|exists:poliklinik,kd_poli',
            'kd_dokter' => 'required|string|max:20|exists:dokter,kd_dokter',
        ]);

        $now = now('Asia/Jakarta');
        $date = $now->toDateString();
        $time = $now->format('H:i:s');
        $weekday = self::WEEKDAYS[$now->dayOfWeekIso];
        $service = self::SERVICES[$data['service_code']];

        $registration = DB::transaction(function () use ($data, $date, $time, $weekday) {
            $patient = DB::table('pasien')
                ->where('no_rkm_medis', $data['no_rkm_medis'])
                ->first(['no_rkm_medis', 'nm_pasien', 'kd_pj']);
            $clinic = DB::table('poliklinik')
                ->where('kd_poli', $data['kd_poli'])
                ->where('status', '1')
                ->first(['kd_poli', 'registrasilama']);
            $doctorIsScheduled = DB::table('jadwal')
                ->join('dokter', 'jadwal.kd_dokter', '=', 'dokter.kd_dokter')
                ->where('jadwal.kd_poli', $data['kd_poli'])
                ->where('jadwal.kd_dokter', $data['kd_dokter'])
                ->where('jadwal.hari_kerja', $weekday)
                ->where('dokter.status', '1')
                ->exists();

            if ($patient === null) {
                throw ValidationException::withMessages([
                    'no_rkm_medis' => 'Pasien dengan No. Rekam Medis tersebut tidak ditemukan.',
                ]);
            }

            if ($clinic === null) {
                throw ValidationException::withMessages([
                    'kd_poli' => 'Poliklinik yang dipilih tidak aktif.',
                ]);
            }

            if (! $doctorIsScheduled) {
                throw ValidationException::withMessages([
                    'kd_dokter' => 'Dokter tidak memiliki jadwal aktif di poliklinik ini hari ini.',
                ]);
            }

            $datePrefix = str_replace('-', '/', $date).'/';
            $todayRegistrations = DB::table('reg_periksa')
                ->where('no_rawat', 'like', $datePrefix.'%')
                ->lockForUpdate()
                ->get(['no_rawat', 'no_reg']);
            $lastVisitSequence = $todayRegistrations->reduce(function ($highest, $row) {
                return max($highest, (int) substr($row->no_rawat, -6));
            }, 0);
            $lastRegistrationSequence = $todayRegistrations->reduce(function ($highest, $row) {
                return max($highest, (int) $row->no_reg);
            }, 0);

            if ($lastVisitSequence >= 999999 || $lastRegistrationSequence >= 99999999) {
                throw ValidationException::withMessages([
                    'no_rkm_medis' => 'Nomor registrasi hari ini sudah mencapai batas.',
                ]);
            }

            $datePrefix = str_replace('-', '/', $date).'/';
            $todayPolyclinicQueueCount = DB::table('antripoli')
                ->where('no_rawat', 'like', $datePrefix.'%')
                ->lockForUpdate()
                ->get(['no_rawat'])
                ->count();

            if ($todayPolyclinicQueueCount >= 99) {
                throw ValidationException::withMessages([
                    'service_code' => 'Nomor antrean layanan ini untuk hari ini sudah mencapai batas.',
                ]);
            }

            $noRawat = $datePrefix.sprintf('%06d', $lastVisitSequence + 1);
            $noReg = sprintf('%04d', $lastRegistrationSequence + 1);

            DB::table('reg_periksa')->insert([
                'no_reg' => $noReg,
                'no_rawat' => $noRawat,
                'tgl_registrasi' => $date,
                'jam_reg' => $time,
                'kd_dokter' => $data['kd_dokter'],
                'no_rkm_medis' => $patient->no_rkm_medis,
                'kd_poli' => $clinic->kd_poli,
                'biaya_reg' => $clinic->registrasilama,
                'stts' => 'Belum',
                'stts_daftar' => 'Lama',
                'status_lanjut' => 'Ralan',
                'kd_pj' => $patient->kd_pj,
                'status_bayar' => 'Belum Bayar',
                'status_poli' => 'Lama',
            ]);

            DB::table('antripoli')->insert([
                'kd_dokter' => $data['kd_dokter'],
                'kd_poli' => $clinic->kd_poli,
                'status' => '0',
                'no_rawat' => $noRawat,
            ]);
            $number = sprintf('P-%02d', $todayPolyclinicQueueCount + 1);

            return [
                'patient' => $patient,
                'no_rawat' => $noRawat,
                'no_reg' => $noReg,
                'number' => $number,
            ];
        }, 5);

        return view('antrianpoli-ticket', [
            'error' => null,
            'number' => $registration['number'],
            'service' => $service,
            'patient' => $registration['patient'],
            'no_rawat' => $registration['no_rawat'],
            'no_reg' => $registration['no_reg'],
            'date' => $date,
            'time' => $time,
        ]);
    }

    public function checkMedicalRecordNumber(Request $request)
    {
        $data = $request->validate([
            'no_rkm_medis' => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/'],
        ]);

        return response()->json([
            'exists' => DB::table('pasien')
                ->where('no_rkm_medis', $data['no_rkm_medis'])
                ->exists(),
        ]);
    }

    public function issue(string $code)
    {
        abort_unless($code === 'A', 404);

        $now = now('Asia/Jakarta');
        $date = $now->toDateString();
        $time = $now->format('H:i:s');
        $service = self::SERVICES[$code];

        $ticket = DB::transaction(function () use ($code, $date, $time) {
            $todayNumbers = DB::table('antriloketcetak')
                ->where('tanggal', $date)
                ->lockForUpdate()
                ->pluck('nomor');

            $lastSequence = $todayNumbers->reduce(function ($highest, $number) use ($code) {
                if (preg_match('/^'.preg_quote($code, '/').'-(\d{2})$/', $number, $matches) === 1) {
                    return max($highest, (int) $matches[1]);
                }

                return $highest;
            }, 0);

            if ($lastSequence >= 99) {
                return null;
            }

            $number = sprintf('%s-%02d', $code, $lastSequence + 1);
            DB::table('antriloketcetak')->insert([
                'tanggal' => $date,
                'jam' => $time,
                'nomor' => $number,
            ]);

            return $number;
        }, 5);

        if ($ticket === null) {
            return response()->view('antrianpoli-ticket', [
                'error' => 'Nomor antrean layanan ini untuk hari ini sudah mencapai batas.',
                'number' => null,
                'service' => $service,
                'date' => $date,
                'time' => $time,
            ], 409);
        }

        return view('antrianpoli-ticket', [
            'error' => null,
            'number' => $ticket,
            'service' => $service,
            'date' => $date,
            'time' => $time,
        ]);
    }
}

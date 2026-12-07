<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QueueCallController extends Controller
{
    private const SERVICES = [
        'P' => [
            'name' => 'Poliklinik',
        ],
        'A' => [
            'name' => 'Administrasi',
        ],
    ];

    public function polyclinic()
    {
        return $this->dashboard('P');
    }

    public function administration()
    {
        return $this->dashboard('A');
    }

    public function status(string $code)
    {
        $this->service($code);

        return response()->json($this->queueSnapshot($code));
    }

    public function publish(Request $request, string $code)
    {
        $this->service($code);
        $data = $request->validate([
            'number' => 'required|string|max:20',
        ]);
        $tickets = collect($this->queueSnapshot($code)['tickets']);
        $ticket = $tickets->first(function ($candidate) use ($code, $data) {
            $number = $code === 'P' ? $candidate['number'] : $candidate;

            return $number === $data['number'];
        });

        if ($ticket === null) {
            return response()->json([
                'message' => 'Nomor antrean tidak ditemukan untuk hari ini.',
            ], 422);
        }

        $now = now('Asia/Jakarta');
        $call = [
            'event_id' => (string) Str::uuid(),
            'service_code' => $code,
            'number' => $code === 'P' ? $ticket['number'] : $ticket,
            'patient_name' => $code === 'P' ? $ticket['patient_name'] : null,
            'clinic_name' => $code === 'P' ? $ticket['clinic_name'] : null,
            'called_at' => $now->format('H:i:s'),
            'published_at' => $now->timestamp,
        ];

        Cache::store('file')->put(
            "display-call:{$now->toDateString()}:{$code}",
            $call,
            $now->copy()->endOfDay()
        );

        return response()->json(['call' => $call]);
    }

    private function dashboard(string $code)
    {
        $service = $this->service($code);

        return view('pemanggil', [
            'service' => $service,
            'serviceCode' => $code,
            'snapshot' => $this->queueSnapshot($code),
            'statusUrl' => route('pemanggil.status', ['code' => $code]),
            'publishUrl' => route('pemanggil.publish', ['code' => $code]),
        ]);
    }

    private function service(string $code): array
    {
        abort_unless(isset(self::SERVICES[$code]), 404);

        return self::SERVICES[$code];
    }

    private function queueSnapshot(string $code): array
    {
        $today = now('Asia/Jakarta')->toDateString();
        if ($code === 'P') {
            $datePrefix = str_replace('-', '/', $today).'/';
            $tickets = DB::table('antripoli')
                ->join('reg_periksa', 'antripoli.no_rawat', '=', 'reg_periksa.no_rawat')
                ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
                ->join('poliklinik', 'antripoli.kd_poli', '=', 'poliklinik.kd_poli')
                ->where('antripoli.no_rawat', 'like', $datePrefix.'%')
                ->orderBy('antripoli.no_rawat')
                ->get(['pasien.nm_pasien as patient_name', 'poliklinik.nm_poli as clinic_name'])
                ->values()
                ->map(fn ($ticket, $index) => [
                    'number' => sprintf('P-%02d', $index + 1),
                    'patient_name' => $ticket->patient_name,
                    'clinic_name' => $ticket->clinic_name,
                ]);
        } else {
            $tickets = DB::table('antriloketcetak')
                ->where('tanggal', $today)
                ->where('nomor', 'like', $code.'-%')
                ->orderBy('nomor')
                ->get(['nomor'])
                ->filter(fn ($ticket) => $this->sequenceFor($ticket->nomor, $code) !== null)
                ->values();
        }

        return [
            'service_code' => $code,
            'service_name' => self::SERVICES[$code]['name'],
            'ticket_date' => $today,
            'tickets' => $code === 'P'
                ? $tickets->all()
                : $tickets->pluck('nomor')->all(),
        ];
    }

    private function sequenceFor(?string $number, string $code): ?int
    {
        if ($number === null || preg_match('/^'.preg_quote($code, '/').'-(\d{2})$/', $number, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }
}

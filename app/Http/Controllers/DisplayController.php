<?php

namespace App\Http\Controllers;

use Bestmomo\LaravelEdgeTts\Contracts\TtsSynthesizer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class DisplayController extends Controller
{
    public function index()
    {
        return view('display-antrean', [
            'statusUrl' => route('display-antrean.status'),
        ]);
    }

    public function status()
    {
        $today = now('Asia/Jakarta')->toDateString();
        $cache = Cache::store('file');

        return response()->json([
            'ticket_date' => $today,
            'calls' => [
                'P' => $cache->get("display-call:{$today}:P"),
                'A' => $cache->get("display-call:{$today}:A"),
            ],
        ]);
    }

    public function speech(TtsSynthesizer $tts, string $code, string $eventId)
    {
        abort_unless(in_array($code, ['P', 'A'], true) && Str::isUuid($eventId), 404);

        $today = now('Asia/Jakarta')->toDateString();
        $cache = Cache::store('file');
        $call = $cache->get("display-call:{$today}:{$code}");
        abort_unless(is_array($call) && hash_equals((string) ($call['event_id'] ?? ''), $eventId), 404);

        $text = !empty($call['patient_name']) && !empty($call['clinic_name'])
            ? "Pasien dengan nama {$call['patient_name']} dengan nomor antrian {$call['number']} silakan menuju ke {$call['clinic_name']}"
            : 'Nomor antrian '.str_replace('-', ' ', (string) $call['number']).'. Silakan menuju loket administrasi.';
        $voice = (string) config('services.edge_tts.voice', 'id-ID-GadisNeural');
        $rate = (string) config('services.edge_tts.rate', '+0%');
        $timeout = (float) config('services.edge_tts.timeout', 30);
        $cacheTtl = (int) config('services.edge_tts.cache_ttl', 86400);
        $cache = Cache::store('file');
        $cacheKey = 'display-edge-tts:'.hash('sha256', implode('|', [$voice, $rate, $text]));
        $headers = [
            'Content-Type' => 'audio/mpeg',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'X-Accel-Buffering' => 'no',
        ];
        $cachedAudio = $cache->get($cacheKey);

        if (is_string($cachedAudio) && $cachedAudio !== '') {
            return response($cachedAudio, 200, $headers);
        }

        try {
            $audio = '';
            $tts->synthesizeStream($text, $voice, [
                'rate' => $rate,
                'timeout' => $timeout,
            ], function (string $chunk) use (&$audio) {
                $audio .= $chunk;
            });

            if ($audio === '') {
                throw new \RuntimeException('Edge TTS returned empty audio.');
            }

            if ($cacheTtl > 0) {
                $cache->put($cacheKey, $audio, now()->addSeconds($cacheTtl));
            }
        } catch (\Throwable $exception) {
            report($exception);
            logger()->warning('Edge TTS failed to synthesize queue announcement.', [
                'voice' => $voice,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Suara panggilan gagal dibuat. Periksa koneksi Edge TTS server.',
            ], 503);
        }

        return response($audio, 200, $headers);
    }
}

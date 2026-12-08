<?php

namespace Tests\Feature;

use Bestmomo\LaravelEdgeTts\Contracts\TtsSynthesizer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Mockery;
use Tests\TestCase;

class DisplaySpeechTest extends TestCase
{
    public function test_display_speech_returns_edge_tts_audio_for_administration_and_polyclinic(): void
    {
        $today = now('Asia/Jakarta')->toDateString();
        $tts = Mockery::mock(TtsSynthesizer::class);

        foreach (['A', 'P'] as $code) {
            $eventId = (string) Str::uuid();
            $call = [
                'event_id' => $eventId,
                'number' => $code.'-'.$eventId,
                'patient_name' => $code === 'P' ? 'Pasien Uji '.$eventId : null,
                'clinic_name' => $code === 'P' ? 'Poliklinik Uji' : null,
                'published_at' => now('Asia/Jakarta')->timestamp,
            ];
            Cache::store('file')->put("display-call:{$today}:{$code}", $call, 60);

            $tts->shouldReceive('synthesizeStream')
                ->once()
                ->withArgs(function ($text, $voice, $options, $callback) use ($code, $eventId) {
                    return $voice === 'id-ID-GadisNeural'
                        && $options['rate'] === '+0%'
                        && is_callable($callback)
                        && ($code === 'A'
                            ? str_starts_with($text, 'Nomor antrean A ')
                            : str_contains($text, 'Pasien Uji '.$eventId) && str_contains($text, 'Poliklinik Uji'));
                })
                ->andReturnUsing(function ($text, $voice, $options, $callback) {
                    $callback('fake-mp3-audio');
                });

            $this->app->instance(TtsSynthesizer::class, $tts);

            $response = $this->get(route('display-antrean.speech', [
                'code' => $code,
                'eventId' => $eventId,
            ]));

            $response->assertOk()->assertHeader('Content-Type', 'audio/mpeg');
            $response->assertContent('fake-mp3-audio');
        }

        Cache::store('file')->forget("display-call:{$today}:A");
        Cache::store('file')->forget("display-call:{$today}:P");
    }
}

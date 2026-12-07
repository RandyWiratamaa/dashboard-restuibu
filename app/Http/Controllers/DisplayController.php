<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;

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
}

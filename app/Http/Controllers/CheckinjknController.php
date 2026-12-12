<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CheckinjknController extends Controller
{
    public function check_data(Request $request)
    {
        $validated = $request->validate([
            'nomorkartu' => ['required'],
        ]);

        $visit = DB::table('referensi_mobilejkn_bpjs')
            ->join('dokter', 'referensi_mobilejkn_bpjs.kodedokter', '=', 'dokter.kd_dokter')
            ->where('nomorkartu', $validated['nomorkartu'])
            ->where('status', 'belum')
            ->whereDate('tanggalperiksa', now('Asia/Jakarta')->toDateString())
            ->first(['no_rawat']);

        if (!$visit) {
            return response()->json([
                'exists' => false,
                'message' => 'Data kunjungan JKN hari ini tidak ditemukan. Periksa kembali nomor kartu atau jadwal Anda.',
            ]);
        }

        session([
            'jkn_checkin.no_rawat' => $visit->no_rawat,
            'jkn_checkin.frista_verified' => false,
        ]);

        return response()->json([
            'exists' => true,
            'message' => 'Data kunjungan JKN hari ini ditemukan.',
            'redirect_url' => route('checkinjkn.verification'),
        ]);
    }

    public function verification()
    {
        $noRawat = session('jkn_checkin.no_rawat');

        if (!$noRawat) {
            return redirect()->route('antrianpoli');
        }

        $visit = DB::table('referensi_mobilejkn_bpjs as jkn')
            ->leftJoin('pasien', 'pasien.no_rkm_medis', '=', 'jkn.norm')
            ->leftJoin('maping_poli_bpjs as poli_jkn', 'poli_jkn.kd_poli_bpjs', '=', 'jkn.kodepoli')
            ->leftJoin('maping_dokter_dpjpvclaim as dokter_jkn', 'dokter_jkn.kd_dokter_bpjs', '=', 'jkn.kodedokter')
            ->where('jkn.no_rawat', $noRawat)
            ->where('jkn.status', 'belum')
            ->whereDate('jkn.tanggalperiksa', now('Asia/Jakarta')->toDateString())
            ->first([
                'jkn.no_rawat', 'jkn.nomorkartu', 'jkn.nik', 'jkn.norm',
                'jkn.tanggalperiksa', 'jkn.kodepoli', 'jkn.kodedokter',
                'jkn.nomorantrean', 'jkn.angkaantrean',
                'jkn.jeniskunjungan', 'pasien.nm_pasien', 'poli_jkn.nm_poli_bpjs',
                'dokter_jkn.nm_dokter_bpjs',
            ]);

        if (!$visit) {
            session()->forget('jkn_checkin');

            return redirect()->route('antrianpoli')->with('status', 'Data kunjungan JKN tidak lagi tersedia.');
        }

        return view('checkinjkn-verifikasi', [
            'visit' => $visit,
            'fristaVerified' => (bool) session('jkn_checkin.frista_verified', false),
        ]);
    }

    public function confirmFrista()
    {
        if (!session('jkn_checkin.no_rawat')) {
            return redirect()->route('antrianpoli');
        }

        session(['jkn_checkin.frista_verified' => true]);

        return redirect()->route('checkinjkn.verification');
    }
}

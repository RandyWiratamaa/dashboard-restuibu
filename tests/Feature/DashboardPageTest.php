<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('booking_operasi', function (Blueprint $table) {
            $table->string('no_rawat');
            $table->string('kd_ruang_ok');
            $table->date('tanggal');
        });

        Schema::connection('sqlite')->create('reg_periksa', function (Blueprint $table) {
            $table->string('no_rawat');
            $table->string('no_rkm_medis');
        });

        Schema::connection('sqlite')->create('pasien', function (Blueprint $table) {
            $table->string('no_rkm_medis');
            $table->string('nm_pasien');
        });

        Schema::connection('sqlite')->create('ruang_ok', function (Blueprint $table) {
            $table->string('kd_ruang_ok');
            $table->string('nm_ruang_ok');
        });

        Schema::connection('sqlite')->create('jadwal', function (Blueprint $table) {
            $table->string('kd_dokter');
            $table->string('kd_poli');
            $table->string('hari_kerja');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
        });

        Schema::connection('sqlite')->create('dokter', function (Blueprint $table) {
            $table->string('kd_dokter');
            $table->string('nm_dokter');
        });

        Schema::connection('sqlite')->create('poliklinik', function (Blueprint $table) {
            $table->string('kd_poli');
            $table->string('nm_poli');
        });

        Schema::connection('sqlite')->create('kamar', function (Blueprint $table) {
            $table->string('statusdata');
            $table->string('kelas')->nullable();
            $table->string('status')->nullable();
            $table->integer('trf_kamar')->nullable();
        });
    }

    public function test_schedule_page_renders_operation_doctor_and_room_data(): void
    {
        $today = now('Asia/Jakarta')->toDateString();
        $weekday = [
            1 => 'SENIN',
            2 => 'SELASA',
            3 => 'RABU',
            4 => 'KAMIS',
            5 => 'JUMAT',
            6 => 'SABTU',
            7 => 'AKHAD',
        ][now('Asia/Jakarta')->dayOfWeekIso];

        DB::table('booking_operasi')->insert([
            'no_rawat' => '2026/12/08/000001',
            'kd_ruang_ok' => 'OK01',
            'tanggal' => $today,
        ]);
        DB::table('reg_periksa')->insert([
            'no_rawat' => '2026/12/08/000001',
            'no_rkm_medis' => '000001',
        ]);
        DB::table('pasien')->insert([
            'no_rkm_medis' => '000001',
            'nm_pasien' => 'Pasien Operasi Uji',
        ]);
        DB::table('ruang_ok')->insert([
            'kd_ruang_ok' => 'OK01',
            'nm_ruang_ok' => 'Kamar Operasi Satu',
        ]);
        DB::table('jadwal')->insert([
            'kd_dokter' => 'D0001',
            'kd_poli' => 'U0001',
            'hari_kerja' => $weekday,
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);
        DB::table('dokter')->insert([
            'kd_dokter' => 'D0001',
            'nm_dokter' => 'Dokter Jadwal Uji',
        ]);
        DB::table('poliklinik')->insert([
            'kd_poli' => 'U0001',
            'nm_poli' => 'Poliklinik Uji',
        ]);
        DB::table('kamar')->insert([
            ['statusdata' => '1', 'kelas' => 'VIP', 'status' => 'KOSONG', 'trf_kamar' => 450000],
            ['statusdata' => '1', 'kelas' => 'VIP', 'status' => 'ISI', 'trf_kamar' => 450000],
        ]);

        $this->get('/jadwaloperasi')
            ->assertOk()
            ->assertSee('Jadwal Operasi')
            ->assertSee('Pasien Operasi Uji')
            ->assertSee('Dokter Jadwal Uji')
            ->assertSee('Poliklinik Uji')
            ->assertSee('Kamar Operasi Satu')
            ->assertSee('450.000')
            ->assertSee('Jumlah Kamar: 2')
            ->assertSee('Tersedia: 1');
    }
}

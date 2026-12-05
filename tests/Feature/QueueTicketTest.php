<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class QueueTicketTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::connection('sqlite')->create('antriloketcetak', function (Blueprint $table) {
            $table->date('tanggal');
            $table->time('jam')->nullable();
            $table->string('nomor', 4);
            $table->primary(['tanggal', 'nomor']);
        });

        Schema::connection('sqlite')->create('pasien', function (Blueprint $table) {
            $table->string('no_rkm_medis', 15)->primary();
            $table->string('nm_pasien', 40)->nullable();
            $table->string('kd_pj', 3);
        });

        Schema::connection('sqlite')->create('poliklinik', function (Blueprint $table) {
            $table->string('kd_poli', 5)->primary();
            $table->string('nm_poli', 50);
            $table->float('registrasilama');
            $table->string('status', 1);
        });

        Schema::connection('sqlite')->create('dokter', function (Blueprint $table) {
            $table->string('kd_dokter', 20)->primary();
            $table->string('nm_dokter', 50);
            $table->string('status', 1);
        });

        Schema::connection('sqlite')->create('jadwal', function (Blueprint $table) {
            $table->string('kd_dokter', 20);
            $table->string('hari_kerja', 10);
            $table->time('jam_mulai');
            $table->time('jam_selesai')->nullable();
            $table->string('kd_poli', 5)->nullable();
        });

        Schema::connection('sqlite')->create('reg_periksa', function (Blueprint $table) {
            $table->string('no_reg', 8)->nullable();
            $table->string('no_rawat', 17)->primary();
            $table->date('tgl_registrasi')->nullable();
            $table->time('jam_reg')->nullable();
            $table->string('kd_dokter', 20)->nullable();
            $table->string('no_rkm_medis', 15)->nullable();
            $table->string('kd_poli', 5)->nullable();
            $table->float('biaya_reg')->nullable();
            $table->string('stts', 30)->nullable();
            $table->string('stts_daftar', 20);
            $table->string('status_lanjut', 10);
            $table->string('kd_pj', 3);
            $table->integer('umurdaftar')->nullable();
            $table->string('sttsumur', 2)->nullable();
            $table->string('status_bayar', 20);
            $table->string('status_poli', 10);
        });
    }

    public function test_it_issues_service_numbers_and_resets_the_sequence_each_day(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 5)->setTime(10, 0));

        $this->get('/antrianpoli')
            ->assertOk()
            ->assertSee('Poliklinik')
            ->assertSee('Administrasi')
            ->assertSee('data-service-code="P"', false)
            ->assertSee(route('antrianpoli.issue', ['code' => 'A']), false);

        $this->post('/antrianpoli/A/ambil')->assertOk()->assertSee('A-01');
        $this->post('/antrianpoli/A/ambil')->assertOk()->assertSee('A-02')->assertDontSee('No. RM:');
        $this->post('/antrianpoli/P/ambil')->assertNotFound();

        $this->travelTo(now('Asia/Jakarta')->addDay());

        $this->post('/antrianpoli/A/ambil')->assertOk()->assertSee('A-01');
        $this->assertSame(3, DB::table('antriloketcetak')->count());
        $this->assertSame(0, DB::table('reg_periksa')->count());
    }

    public function test_registration_creates_a_visit_and_queue_ticket_for_an_existing_patient(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 5)->setTime(10, 0));
        DB::table('pasien')->insert([
            'no_rkm_medis' => '000123',
            'nm_pasien' => 'Pasien Uji',
            'kd_pj' => 'A02',
        ]);
        DB::table('poliklinik')->insert([
            'kd_poli' => 'U0001',
            'nm_poli' => 'Poliklinik Kandungan',
            'registrasilama' => 35000,
            'status' => '1',
        ]);
        DB::table('dokter')->insert([
            'kd_dokter' => 'D0001',
            'nm_dokter' => 'Dokter Uji',
            'status' => '1',
        ]);
        DB::table('jadwal')->insert([
            'kd_dokter' => 'D0001',
            'hari_kerja' => 'SABTU',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
            'kd_poli' => 'U0001',
        ]);

        $this->get('/antrianpoli')
            ->assertOk()
            ->assertSee('data-open-registration', false)
            ->assertSee('No. Rekam Medis')
            ->assertSee('data-numpad-digit="1"', false)
            ->assertSee('id="check-medical-record"', false);

        $this->postJson('/antrianpoli/cek-no-rm', ['no_rkm_medis' => '000123'])
            ->assertOk()
            ->assertExactJson(['exists' => true]);
        $this->postJson('/antrianpoli/cek-no-rm', ['no_rkm_medis' => '999999'])
            ->assertOk()
            ->assertExactJson(['exists' => false]);

        $this->post('/antrianpoli/registrasi', [
            'service_code' => 'P',
            'no_rkm_medis' => '000123',
            'kd_poli' => 'U0001',
            'kd_dokter' => 'D0001',
        ])->assertOk()
            ->assertSee('P-01')
            ->assertSee('Pasien Uji')
            ->assertSee('2026/12/05/000001')
            ->assertSee('0001');

        $this->assertSame(1, DB::table('reg_periksa')->count());
        $this->assertSame(1, DB::table('antriloketcetak')->count());
    }
}

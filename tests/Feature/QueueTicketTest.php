<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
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

        Schema::connection('sqlite')->create('antripoli', function (Blueprint $table) {
            $table->string('kd_dokter', 20)->nullable();
            $table->string('kd_poli', 5)->nullable();
            $table->string('status', 1)->nullable();
            $table->string('no_rawat', 17);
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

    public function test_registration_creates_a_visit_and_polyclinic_queue_entry_for_an_existing_patient(): void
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
            ->assertSee('2026/12/05/000001');

        $this->assertSame(1, DB::table('reg_periksa')->count());
        $this->assertSame(1, DB::table('antripoli')->count());
        $this->assertSame(0, DB::table('antriloketcetak')->count());
        $this->assertDatabaseHas('antripoli', [
            'kd_dokter' => 'D0001',
            'kd_poli' => 'U0001',
            'status' => '0',
            'no_rawat' => '2026/12/05/000001',
        ]);
    }

    public function test_staff_dashboards_only_list_their_own_tickets_from_today(): void
    {
        $this->travelTo(now('Asia/Jakarta')->setDate(2026, 12, 5)->setTime(10, 0));
        Cache::store('file')->forget('display-call:2026-12-05:P');
        Cache::store('file')->forget('display-call:2026-12-05:A');

        DB::table('antriloketcetak')->insert([
            ['tanggal' => '2026-12-04', 'jam' => '08:00:00', 'nomor' => 'A-01'],
            ['tanggal' => '2026-12-05', 'jam' => '08:02:00', 'nomor' => 'A-01'],
        ]);
        DB::table('reg_periksa')->insert([
            [
                'no_reg' => '0001',
                'no_rawat' => '2026/12/05/000001',
                'tgl_registrasi' => '2026-12-05',
                'no_rkm_medis' => '000123',
                'kd_poli' => 'U0001',
                'stts_daftar' => 'Lama',
                'status_lanjut' => 'Ralan',
                'kd_pj' => 'A02',
                'status_bayar' => 'Belum Bayar',
                'status_poli' => 'Lama',
            ],
            [
                'no_reg' => '0002',
                'no_rawat' => '2026/12/05/000002',
                'tgl_registrasi' => '2026-12-05',
                'no_rkm_medis' => '000124',
                'kd_poli' => 'U0001',
                'stts_daftar' => 'Lama',
                'status_lanjut' => 'Ralan',
                'kd_pj' => 'A02',
                'status_bayar' => 'Belum Bayar',
                'status_poli' => 'Lama',
            ],
        ]);
        DB::table('pasien')->insert([
            ['no_rkm_medis' => '000123', 'nm_pasien' => 'Pasien Uji', 'kd_pj' => 'A02'],
            ['no_rkm_medis' => '000124', 'nm_pasien' => 'Pasien Kedua', 'kd_pj' => 'A02'],
        ]);
        DB::table('poliklinik')->insert([
            ['kd_poli' => 'U0001', 'nm_poli' => 'Poliklinik Kandungan', 'registrasilama' => 35000, 'status' => '1'],
        ]);
        DB::table('antripoli')->insert([
            ['kd_dokter' => 'D0001', 'kd_poli' => 'U0001', 'status' => '0', 'no_rawat' => '2026/12/05/000001'],
            ['kd_dokter' => 'D0001', 'kd_poli' => 'U0001', 'status' => '0', 'no_rawat' => '2026/12/05/000002'],
        ]);

        $this->get('/pemanggil/poliklinik')
            ->assertOk()
            ->assertSee('Pemanggil Antrean Poliklinik');
        $this->get('/pemanggil/administrasi')
            ->assertOk()
            ->assertSee('Pemanggil Antrean Administrasi');

        $this->get('/pemanggil/P/status')
            ->assertOk()
            ->assertJsonPath('ticket_date', '2026-12-05')
            ->assertJsonPath('tickets.0.number', 'P-01')
            ->assertJsonPath('tickets.0.patient_name', 'Pasien Uji')
            ->assertJsonPath('tickets.0.clinic_name', 'Poliklinik Kandungan')
            ->assertJsonPath('tickets.1.number', 'P-02')
            ->assertJsonPath('tickets.1.patient_name', 'Pasien Kedua');

        $this->get('/pemanggil/A/status')
            ->assertOk()
            ->assertJsonPath('tickets', ['A-01']);

        $this->get('/display-antrean')
            ->assertOk()
            ->assertSee('data-call-status-url', false)
            ->assertSee('called-number-P', false)
            ->assertSee('called-number-A', false);

        $this->get('/display-antrean/status')
            ->assertOk()
            ->assertJsonPath('calls.P', null)
            ->assertJsonPath('calls.A', null);

        $this->postJson('/pemanggil/P/publish', ['number' => 'P-01'])
            ->assertOk()
            ->assertJsonPath('call.number', 'P-01');
        $this->postJson('/pemanggil/A/publish', ['number' => 'A-01'])
            ->assertOk()
            ->assertJsonPath('call.number', 'A-01');

        $this->get('/display-antrean/status')
            ->assertOk()
            ->assertJsonPath('calls.P.number', 'P-01')
            ->assertJsonPath('calls.P.patient_name', 'Pasien Uji')
            ->assertJsonPath('calls.P.clinic_name', 'Poliklinik Kandungan')
            ->assertJsonPath('calls.A.number', 'A-01');

        $this->assertDatabaseHas('antripoli', [
            'no_rawat' => '2026/12/05/000001',
            'status' => '0',
        ]);
        $this->assertFalse(Schema::hasColumn('antriloketcetak', 'dipanggil_at'));

        Cache::store('file')->forget('display-call:2026-12-05:P');
        Cache::store('file')->forget('display-call:2026-12-05:A');
    }
}

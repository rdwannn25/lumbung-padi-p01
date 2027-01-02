<?php

namespace Tests\Feature;

use App\Models\DusunDistribution;
use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnifiedLumbungSyncTest extends TestCase
{
    use RefreshDatabase;

    private User $petani;

    private User $pengurus;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->petani = User::where('email', 'petani@lumbung.desa.id')->firstOrFail();
        $this->pengurus = User::where('email', 'pengurus@lumbung.desa.id')->firstOrFail();
        $this->admin = User::where('email', 'admin@lumbung.desa.id')->firstOrFail();
    }

    public function test_initial_seeded_state_is_consistent_across_all_roles(): void
    {
        $petaniResponse = $this->withToken($this->petani->api_token)
            ->getJson('/api/setoran-gabah')
            ->assertOk();

        $petaniResponse->assertJsonPath('farmer_metrics.total_gabah_kg', 1250);
        $petaniResponse->assertJsonPath('farmer_metrics.rice_balance_kg', 640);
        $petaniResponse->assertJsonPath('farmer_metrics.total_rice_withdrawn_kg', 160);
        $petaniResponse->assertJsonPath('farmer_metrics.withdrawal_count', 3);
        $petaniResponse->assertJsonPath('farmer_metrics.last_deposit_status', 'Terverifikasi');

        $rekapResponse = $this->withToken($this->admin->api_token)
            ->getJson('/api/rekap')
            ->assertOk();

        $rekapResponse->assertJsonPath('indikator.total_gudang', 2);
        $rekapResponse->assertJsonPath('indikator.jumlah_gudang_kritis', 0);
        $rekapResponse->assertJsonPath('indikator.total_sisa_stok_kg', 300);
        $rekapResponse->assertJsonPath('indikator.total_penerimaan_kg', 120);
        $rekapResponse->assertJsonPath('indikator.total_penyaluran_kg', 120);
        $rekapResponse->assertJsonPath('indikator.total_penyaluran_warga_kg', 120);
        $rekapResponse->assertJsonPath('indikator.registered_farmers_count', 5);
        $rekapResponse->assertJsonPath('indikator.poktan_count', 4);
        $rekapResponse->assertJsonPath('indikator.total_kk_penerima', 230);
        $rekapResponse->assertJsonPath('dusun_distributions.0.distributed_kg', 40);
        $rekapResponse->assertJsonPath('dusun_distributions.1.distributed_kg', 45);
        $rekapResponse->assertJsonPath('dusun_distributions.2.distributed_kg', 35);
    }

    public function test_farmer_deposit_and_milling_synchronizes_all_three_roles(): void
    {
        $variety = JenisBeras::where('kode_jenis', 'BRS-03')->firstOrFail();
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();

        $depositRes = $this->withToken($this->petani->api_token)
            ->postJson('/api/setoran-gabah', [
                'deposit_date' => '2026-12-16',
                'jenis_beras_id' => $variety->id,
                'estimated_gabah_kg' => 250,
                'land_location_note' => 'Blok Sawah Timur RT 02',
            ])
            ->assertCreated();

        $depositId = $depositRes->json('data.id');
        $depositRes->assertJsonPath('data.status', 'Menunggu Verifikasi');
        $depositRes->assertJsonPath('farmer_metrics.last_deposit_status', 'Menunggu Verifikasi');

        // Pengurus sees pending deposit in queue
        $queueRes = $this->withToken($this->pengurus->api_token)
            ->getJson('/api/setoran-gabah?status=Menunggu%20Verifikasi')
            ->assertOk();
        $this->assertCount(1, $queueRes->json('data'));

        // Pengurus verifies and mills 250 Kg gabah -> 160 Kg rice into GDG-01
        $this->withToken($this->pengurus->api_token)
            ->postJson("/api/setoran-gabah/{$depositId}/proses", [
                'action' => 'approve',
                'warehouse_id' => $gdg01->id,
                'actual_gabah_kg' => 250,
                'rice_yield_kg' => 160,
                'processed_date' => '2026-12-16',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'Selesai Digiling')
            ->assertJsonPath('warehouse.stok_saat_ini', 260);

        // Petani metrics updated
        $this->withToken($this->petani->api_token)
            ->getJson('/api/setoran-gabah')
            ->assertOk()
            ->assertJsonPath('farmer_metrics.total_gabah_kg', 1500)
            ->assertJsonPath('farmer_metrics.rice_balance_kg', 800)
            ->assertJsonPath('farmer_metrics.last_deposit_status', 'Terverifikasi');

        // Admin & Pengurus rekap identical
        $rekap = $this->withToken($this->admin->api_token)
            ->getJson('/api/rekap')
            ->assertOk();

        $rekap->assertJsonPath('indikator.total_sisa_stok_kg', 460);
        $rekap->assertJsonPath('indikator.total_penerimaan_kg', 280);
        $rekap->assertJsonPath('rekap_gudang.0.sisa_stok', 260);
        $rekap->assertJsonPath('rekap_gudang.0.total_masuk_periode', 280);
    }

    public function test_farmer_withdrawal_and_citizen_distribution_enforce_limits_and_minimum_threshold(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $variety = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();
        $dusun = DusunDistribution::where('dusun_name', 'Dusun Krajan')->firstOrFail();

        // Reject farmer withdrawal exceeding farmer balance (640 Kg)
        $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi', [
                'tanggal_transaksi' => '2026-12-16',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $variety->id,
                'transaction_type' => 'OUT_FARMER_WITHDRAWAL',
                'farmer_id' => $this->petani->id,
                'jumlah_kg' => 700,
            ])
            ->assertStatus(422);

        // Valid farmer withdrawal 40 Kg from GDG-01 (100 -> 60 Kg)
        $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi', [
                'tanggal_transaksi' => '2026-12-16',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $variety->id,
                'transaction_type' => 'OUT_FARMER_WITHDRAWAL',
                'farmer_id' => $this->petani->id,
                'jumlah_kg' => 40,
            ])
            ->assertCreated();

        $this->withToken($this->petani->api_token)
            ->getJson('/api/setoran-gabah')
            ->assertOk()
            ->assertJsonPath('farmer_metrics.rice_balance_kg', 600)
            ->assertJsonPath('farmer_metrics.total_rice_withdrawn_kg', 200)
            ->assertJsonPath('farmer_metrics.withdrawal_count', 4);

        // Reject citizen distribution exceeding GDG-01 remaining stock (60 Kg)
        $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi', [
                'tanggal_transaksi' => '2026-12-16',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $variety->id,
                'transaction_type' => 'OUT_CITIZEN_DISTRIBUTION',
                'dusun_id' => $dusun->id,
                'jumlah_kg' => 75,
            ])
            ->assertStatus(422);

        // Valid citizen distribution 25 Kg from GDG-01 (60 -> 35 Kg, below minimum 50 Kg!)
        $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi', [
                'tanggal_transaksi' => '2026-12-16',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $variety->id,
                'transaction_type' => 'OUT_CITIZEN_DISTRIBUTION',
                'dusun_id' => $dusun->id,
                'jumlah_kg' => 25,
            ])
            ->assertCreated()
            ->assertJsonPath('peringatan_minimum', true);

        $rekap = $this->withToken($this->admin->api_token)
            ->getJson('/api/rekap')
            ->assertOk();

        $rekap->assertJsonPath('indikator.total_sisa_stok_kg', 235);
        $rekap->assertJsonPath('indikator.total_penyaluran_kg', 185);
        $rekap->assertJsonPath('indikator.total_penyaluran_warga_kg', 145);
        $rekap->assertJsonPath('indikator.jumlah_gudang_kritis', 1);
        $rekap->assertJsonPath('rekap_gudang.0.sisa_stok', 35);
        $rekap->assertJsonPath('rekap_gudang.0.di_bawah_minimum', true);
        $rekap->assertJsonPath('rekap_gudang.0.status_stok', 'Perlu Perhatian');
        $rekap->assertJsonPath('dusun_distributions.0.distributed_kg', 65);

        // Date filter excludes future/non-matching range while keeping current sisa_stok intact
        $filtered = $this->withToken($this->admin->api_token)
            ->getJson('/api/rekap?tanggal_awal=2026-12-01&tanggal_akhir=2026-12-08')
            ->assertOk();

        $filtered->assertJsonPath('indikator.total_penyaluran_kg', 0);
        $filtered->assertJsonPath('indikator.total_penyaluran_warga_kg', 0);
        $filtered->assertJsonPath('indikator.total_sisa_stok_kg', 235);
    }

    public function test_two_way_farmer_withdrawal_request_and_receipt_endpoints(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $variety = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();

        // Reject exceeding farmer balance (640 Kg)
        $this->withToken($this->petani->api_token)
            ->postJson('/api/penarikan-beras', [
                'requested_kg' => 700,
                'warehouse_id' => $gdg01->id,
                'notes' => 'Melebihi saldo',
            ])
            ->assertStatus(422);

        // Farmer submits valid 30 Kg withdrawal request
        $reqRes = $this->withToken($this->petani->api_token)
            ->postJson('/api/penarikan-beras', [
                'requested_kg' => 30,
                'warehouse_id' => $gdg01->id,
                'notes' => 'Kebutuhan konsumsi keluarga',
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'Menunggu Persetujuan');

        $requestId = $reqRes->json('data.id');

        // Pengurus sees pending queue badge count = 1
        $this->withToken($this->pengurus->api_token)
            ->getJson('/api/rekap')
            ->assertOk()
            ->assertJsonPath('indikator.pending_withdrawals_count', 1)
            ->assertJsonPath('indikator.pending_queue_total', 1);

        // Pengurus approves and hands over rice from GDG-01 (100 -> 70 Kg)
        $approveRes = $this->withToken($this->pengurus->api_token)
            ->postJson("/api/penarikan-beras/{$requestId}/proses", [
                'action' => 'approve',
                'warehouse_id' => $gdg01->id,
                'jenis_beras_id' => $variety->id,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'Disetujui')
            ->assertJsonPath('farmer_metrics.rice_balance_kg', 610)
            ->assertJsonPath('farmer_metrics.total_rice_withdrawn_kg', 190)
            ->assertJsonPath('farmer_metrics.withdrawal_count', 4);

        $txId = $approveRes->json('data.transaction_id');

        // Digital receipt endpoints work
        $this->withToken($this->pengurus->api_token)
            ->getJson("/api/transaksi/{$txId}")
            ->assertOk()
            ->assertJsonPath('data.jumlah_kg', 30);

        $ownDepositId = $this->petani->grainDeposits()->firstOrFail()->id;
        $this->withToken($this->petani->api_token)
            ->getJson("/api/setoran-gabah/{$ownDepositId}")
            ->assertOk();

        $otherDepositId = User::where('email', 'siti.rahma@lumbung.desa.id')->firstOrFail()->grainDeposits()->firstOrFail()->id;
        $this->withToken($this->petani->api_token)
            ->getJson("/api/setoran-gabah/{$otherDepositId}")
            ->assertForbidden();
    }

    public function test_official_village_report_and_demo_role_switcher(): void
    {
        $this->actingAs($this->admin)
            ->get('/laporan/desa?start_date=2026-12-01&end_date=2026-12-31')
            ->assertOk()
            ->assertSee('PEMERINTAH DESA SUKAMAJU')
            ->assertSee('LAPORAN KETAHANAN PANGAN');

        $this->actingAs($this->petani)
            ->get('/laporan/desa')
            ->assertForbidden();

        // Demo switcher forbidden when APP_ENV != local (testing env)
        $this->actingAs($this->admin)
            ->post('/demo/switch-role', ['role' => 'petani'])
            ->assertForbidden();

        // Allowed in local environment (with CSRF token just like browser form)
        app()->detectEnvironment(fn () => 'local');
        $this->actingAs($this->admin)
            ->withSession(['_token' => 'demo-csrf'])
            ->post('/demo/switch-role', ['_token' => 'demo-csrf', 'role' => 'petani'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->petani);
    }

    public function test_role_authorization_boundaries_are_enforced(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $variety = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();

        $this->withToken($this->petani->api_token)
            ->postJson('/api/transaksi', [
                'tanggal_transaksi' => '2026-12-16',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $variety->id,
                'transaction_type' => 'IN_MILLING',
                'jumlah_kg' => 10,
                'pihak_terkait' => 'Test',
            ])
            ->assertForbidden();

        $payload = [
            'kode_gudang' => 'GDG-99',
            'nama_gudang' => 'Test',
            'lokasi' => 'Desa',
            'penanggung_jawab' => 'Admin',
            'batas_minimum' => 50,
            'stok_awal' => 100,
        ];
        $this->withToken($this->pengurus->api_token)->postJson('/api/gudang', $payload)->assertForbidden();
        $this->withToken($this->admin->api_token)->postJson('/api/gudang', $payload)->assertCreated();

        $dusun = DusunDistribution::firstOrFail();
        $this->withToken($this->admin->api_token)
            ->putJson("/api/dusun/{$dusun->id}/status", [
                'report_status' => 'Terverifikasi',
            ])
            ->assertOk()
            ->assertJsonPath('data.report_status', 'Terverifikasi');
    }
}

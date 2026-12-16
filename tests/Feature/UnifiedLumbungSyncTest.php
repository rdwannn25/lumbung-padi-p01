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
        $rekapResponse->assertJsonPath('indikator.total_penerimaan_kg', 0);
        $rekapResponse->assertJsonPath('indikator.total_penyaluran_kg', 0);
        $rekapResponse->assertJsonPath('indikator.total_penyaluran_warga_kg', 0);
        $rekapResponse->assertJsonPath('indikator.total_kk_penerima', 230);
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
        $rekap->assertJsonPath('indikator.total_penerimaan_kg', 160);
        $rekap->assertJsonPath('rekap_gudang.0.sisa_stok', 260);
        $rekap->assertJsonPath('rekap_gudang.0.total_masuk_periode', 160);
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
        $rekap->assertJsonPath('indikator.total_penyaluran_kg', 65);
        $rekap->assertJsonPath('indikator.total_penyaluran_warga_kg', 25);
        $rekap->assertJsonPath('indikator.jumlah_gudang_kritis', 1);
        $rekap->assertJsonPath('rekap_gudang.0.sisa_stok', 35);
        $rekap->assertJsonPath('rekap_gudang.0.di_bawah_minimum', true);
        $rekap->assertJsonPath('rekap_gudang.0.status_stok', 'Perlu Perhatian');
        $rekap->assertJsonPath('dusun_distributions.0.distributed_kg', 25);

        // Date filter excludes future/non-matching range while keeping current sisa_stok intact
        $filtered = $this->withToken($this->admin->api_token)
            ->getJson('/api/rekap?tanggal_awal=2026-12-01&tanggal_akhir=2026-12-10')
            ->assertOk();

        $filtered->assertJsonPath('indikator.total_penyaluran_kg', 0);
        $filtered->assertJsonPath('indikator.total_penyaluran_warga_kg', 0);
        $filtered->assertJsonPath('indikator.total_sisa_stok_kg', 235);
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

        $this->withToken($this->admin->api_token)
            ->postJson('/api/gudang', [
                'kode_gudang' => 'GDG-99',
                'nama_gudang' => 'Test',
                'lokasi' => 'Desa',
                'penanggung_jawab' => 'Admin',
                'batas_minimum' => 50,
                'stok_awal' => 100,
            ])
            ->assertForbidden();

        $dusun = DusunDistribution::firstOrFail();
        $this->withToken($this->admin->api_token)
            ->putJson("/api/dusun/{$dusun->id}/status", [
                'report_status' => 'Terverifikasi',
            ])
            ->assertOk()
            ->assertJsonPath('data.report_status', 'Terverifikasi');
    }
}

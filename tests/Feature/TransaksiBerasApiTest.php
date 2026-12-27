<?php

namespace Tests\Feature;

use App\Models\DusunDistribution;
use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\TransaksiBeras;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiBerasApiTest extends TestCase
{
    use RefreshDatabase;

    private User $petani;

    private User $petaniLain;

    private User $pengurus;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->petani = User::where('email', 'petani@lumbung.desa.id')->firstOrFail();
        $this->petaniLain = User::where('email', 'siti.rahma@lumbung.desa.id')->firstOrFail();
        $this->pengurus = User::where('email', 'pengurus@lumbung.desa.id')->firstOrFail();
        $this->admin = User::where('email', 'admin@lumbung.desa.id')->firstOrFail();
    }

    public function test_unauthenticated_and_invalid_token_requests_return_uniform_401(): void
    {
        $this->getJson('/api/transaksi-beras')
            ->assertUnauthorized()
            ->assertJsonStructure(['success', 'message', 'errors'])
            ->assertJsonPath('success', false);

        $this->withToken('invalid-token-123')
            ->getJson('/api/transaksi-beras')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_sequential_crud_flow_keeps_warehouse_stock_consistent(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $gdg02 = Gudang::where('kode_gudang', 'GDG-02')->firstOrFail();
        $ir64 = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();
        $inpari = JenisBeras::where('kode_jenis', 'BRS-04')->firstOrFail();
        $dusun = DusunDistribution::where('dusun_name', 'Dusun Krajan')->firstOrFail();

        // Awal seeded: GDG-01 = 100 Kg, GDG-02 = 200 Kg
        $this->assertEquals(100.0, (float) $gdg01->stok_saat_ini);
        $this->assertEquals(200.0, (float) $gdg02->stok_saat_ini);

        // 1. POST masuk 150 Kg ke GDG-01 -> stok menjadi 250 Kg
        $createInRes = $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-20',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'jenis' => 'masuk',
                'jumlah_kg' => 150,
                'keterangan' => 'Giling panen musim rendeng',
            ])
            ->assertCreated()
            ->assertJsonStructure(['success', 'message', 'data'])
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.jenis_transaksi', 'masuk')
            ->assertJsonPath('data.jumlah_kg', 150)
            ->assertJsonPath('data.gudang.stok_saat_ini', 250);

        $masukId = $createInRes->json('data.id');
        $this->assertEquals(250.0, (float) $gdg01->fresh()->stok_saat_ini);

        // 2. POST keluar > sisa stok (300 > 250) -> ditolak 422, stok tetap 250 Kg
        $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-21',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'jenis' => 'keluar',
                'dusun_id' => $dusun->id,
                'jumlah_kg' => 300,
                'keterangan' => 'Penyaluran melebihi stok',
            ])
            ->assertStatus(422)
            ->assertJsonStructure(['success', 'message', 'errors'])
            ->assertJsonPath('success', false);

        $this->assertEquals(250.0, (float) $gdg01->fresh()->stok_saat_ini);

        // 3. POST keluar valid 180 Kg dari GDG-01 -> stok menjadi 70 Kg
        $createOutRes = $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-21',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'jenis' => 'keluar',
                'dusun_id' => $dusun->id,
                'jumlah_kg' => 180,
                'keterangan' => 'Penyaluran pangan Dusun Krajan',
            ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.gudang.stok_saat_ini', 70);

        $keluarId = $createOutRes->json('data.id');
        $this->assertEquals(70.0, (float) $gdg01->fresh()->stok_saat_ini);

        // 4. GET dengan filter tanggal, jenis, dan gudang_id
        $filtered = $this->withToken($this->admin->api_token)
            ->getJson("/api/transaksi-beras?tanggal=2026-12-20&jenis=masuk&gudang_id={$gdg01->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('summary.total_transaksi', 1)
            ->assertJsonPath('summary.total_masuk_kg', 150)
            ->assertJsonPath('summary.total_keluar_kg', 0);

        $this->assertSame($masukId, $filtered->json('data.0.id'));

        // 5. PUT koreksi transaksi masuk: ubah 150 -> 50 Kg akan membuat stok 70 - 150 + 50 = -30 -> DITOLAK 422
        $this->withToken($this->pengurus->api_token)
            ->putJson("/api/transaksi-beras/{$masukId}", [
                'jumlah_kg' => 50,
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertEquals(70.0, (float) $gdg01->fresh()->stok_saat_ini);

        // 6. PUT koreksi transaksi keluar: 180 -> 120 Kg dan ganti varietas -> GDG-01 menjadi 130 Kg
        $this->withToken($this->pengurus->api_token)
            ->putJson("/api/transaksi-beras/{$keluarId}", [
                'tanggal_transaksi' => '2026-12-21',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $inpari->id,
                'jenis' => 'keluar',
                'dusun_id' => $dusun->id,
                'jumlah_kg' => 120,
                'keterangan' => 'Koreksi jumlah penyaluran',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.jumlah_kg', 120)
            ->assertJsonPath('data.jenis_beras_id', $inpari->id)
            ->assertJsonPath('data.gudang.stok_saat_ini', 130);

        $this->assertEquals(130.0, (float) $gdg01->fresh()->stok_saat_ini);

        // 7. DELETE transaksi masuk (150 Kg) saat stok 130 Kg -> akan jadi -20 Kg -> DITOLAK 422
        $this->withToken($this->pengurus->api_token)
            ->deleteJson("/api/transaksi-beras/{$masukId}")
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('transaksi_beras', ['id' => $masukId]);
        $this->assertEquals(130.0, (float) $gdg01->fresh()->stok_saat_ini);

        // 8. DELETE transaksi keluar (120 Kg) -> stok GDG-01 kembali menjadi 250 Kg
        $this->withToken($this->pengurus->api_token)
            ->deleteJson("/api/transaksi-beras/{$keluarId}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.stok_saat_ini', 250);

        $this->assertDatabaseMissing('transaksi_beras', ['id' => $keluarId]);
        $this->assertEquals(250.0, (float) $gdg01->fresh()->stok_saat_ini);

        // 9. DELETE transaksi masuk (150 Kg) kini aman -> stok GDG-01 kembali tepat 100 Kg
        $this->withToken($this->pengurus->api_token)
            ->deleteJson("/api/transaksi-beras/{$masukId}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.stok_saat_ini', 100);

        $this->assertDatabaseMissing('transaksi_beras', ['id' => $masukId]);
        $this->assertEquals(100.0, (float) $gdg01->fresh()->stok_saat_ini);
    }

    public function test_role_authorization_and_farmer_isolation_are_strictly_enforced(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $ir64 = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();

        $ownTx = TransaksiBeras::where('farmer_id', $this->petani->id)->firstOrFail();
        $otherFarmerTx = TransaksiBeras::where('farmer_id', $this->petaniLain->id)->firstOrFail();
        $citizenDistTx = TransaksiBeras::where('transaction_type', TransaksiBeras::TYPE_OUT_CITIZEN_DISTRIBUTION)->firstOrFail();

        // Admin Desa bisa read semua transaksi operasional, tapi dilarang POST/PUT/DELETE (403)
        $this->withToken($this->admin->api_token)
            ->getJson('/api/transaksi-beras')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('summary.total_transaksi', 5);

        $this->withToken($this->admin->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-20',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'jenis' => 'masuk',
                'jumlah_kg' => 10,
            ])
            ->assertForbidden()
            ->assertJsonStructure(['success', 'message', 'errors'])
            ->assertJsonPath('success', false);

        $this->withToken($this->admin->api_token)
            ->putJson("/api/transaksi-beras/{$ownTx->id}", ['jumlah_kg' => 10])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withToken($this->admin->api_token)
            ->deleteJson("/api/transaksi-beras/{$ownTx->id}")
            ->assertForbidden()
            ->assertJsonPath('success', false);

        // Petani hanya melihat transaksi miliknya sendiri (3 historis Budi) & tidak bocor daftar petani lain
        $petaniList = $this->withToken($this->petani->api_token)
            ->getJson('/api/transaksi-beras')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('summary.total_transaksi', 3)
            ->assertJsonPath('farmers', []);

        foreach ($petaniList->json('data') as $row) {
            $this->assertSame($this->petani->id, $row['farmer_id']);
        }

        // Petani boleh GET detail miliknya sendiri, tapi 403 untuk milik petani lain atau distribusi warga
        $this->withToken($this->petani->api_token)
            ->getJson("/api/transaksi-beras/{$ownTx->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->withToken($this->petani->api_token)
            ->getJson("/api/transaksi-beras/{$otherFarmerTx->id}")
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withToken($this->petani->api_token)
            ->getJson("/api/transaksi-beras/{$citizenDistTx->id}")
            ->assertForbidden()
            ->assertJsonPath('success', false);

        // Petani dilarang POST/PUT/DELETE (403)
        $this->withToken($this->petani->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-20',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'jenis' => 'masuk',
                'jumlah_kg' => 10,
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withToken($this->petani->api_token)
            ->putJson("/api/transaksi-beras/{$ownTx->id}", ['jumlah_kg' => 10])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withToken($this->petani->api_token)
            ->deleteJson("/api/transaksi-beras/{$ownTx->id}")
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_update_can_move_warehouse_and_rejects_negative_source_warehouse(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $gdg02 = Gudang::where('kode_gudang', 'GDG-02')->firstOrFail();
        $ir64 = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();

        // Tambah masuk 120 Kg ke GDG-01 (100 -> 220 Kg)
        $txId = $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-20',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'jenis' => 'masuk',
                'jumlah_kg' => 120,
            ])
            ->assertCreated()
            ->json('data.id');

        // Pindahkan transaksi masuk tersebut ke GDG-02 -> GDG-01 kembali 100 Kg, GDG-02 naik 200 -> 320 Kg
        $this->withToken($this->pengurus->api_token)
            ->putJson("/api/transaksi-beras/{$txId}", [
                'gudang_id' => $gdg02->id,
            ])
            ->assertOk()
            ->assertJsonPath('data.gudang_id', $gdg02->id);

        $this->assertEquals(100.0, (float) $gdg01->fresh()->stok_saat_ini);
        $this->assertEquals(320.0, (float) $gdg02->fresh()->stok_saat_ini);

        // Keluarkan 250 Kg dari GDG-02 (320 -> 70 Kg)
        $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-21',
                'gudang_id' => $gdg02->id,
                'jenis_beras_id' => $ir64->id,
                'jenis' => 'keluar',
                'pihak_terkait' => 'Warga Dusun Timur',
                'jumlah_kg' => 250,
            ])
            ->assertCreated();

        $this->assertEquals(70.0, (float) $gdg02->fresh()->stok_saat_ini);

        // Coba pindahkan masuk 120 Kg kembali dari GDG-02 ke GDG-01 -> GDG-02 akan jadi -50 Kg -> DITOLAK 422
        $this->withToken($this->pengurus->api_token)
            ->putJson("/api/transaksi-beras/{$txId}", [
                'gudang_id' => $gdg01->id,
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertEquals(100.0, (float) $gdg01->fresh()->stok_saat_ini);
        $this->assertEquals(70.0, (float) $gdg02->fresh()->stok_saat_ini);
    }

    public function test_update_farmer_withdrawal_and_deposit_type_guard(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $ir64 = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();

        // Penarikan valid 40 Kg milik Budi (saldo 640 -> 600, stok GDG-01 100 -> 60)
        $withdrawalId = $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => '2026-12-20',
                'gudang_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'transaction_type' => 'OUT_FARMER_WITHDRAWAL',
                'farmer_id' => $this->petani->id,
                'jumlah_kg' => 40,
            ])
            ->assertCreated()
            ->json('data.id');

        // Koreksi 40 -> 55 Kg berhasil (rollback 40 dulu lalu tarik 55)
        $this->withToken($this->pengurus->api_token)
            ->putJson("/api/transaksi-beras/{$withdrawalId}", [
                'jumlah_kg' => 55,
            ])
            ->assertOk()
            ->assertJsonPath('data.jumlah_kg', 55)
            ->assertJsonPath('data.gudang.stok_saat_ini', 45);

        // Transaksi hasil giling setoran tidak boleh dibalik menjadi transaksi keluar
        $linkedTx = TransaksiBeras::whereNotNull('grain_deposit_id')->firstOrFail();
        $this->withToken($this->pengurus->api_token)
            ->putJson("/api/transaksi-beras/{$linkedTx->id}", [
                'jenis' => 'keluar',
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_validation_and_not_found_return_uniform_json(): void
    {
        $this->withToken($this->pengurus->api_token)
            ->postJson('/api/transaksi-beras', [
                'tanggal_transaksi' => 'bukan-tanggal',
                'gudang_id' => 99999,
                'jenis_beras_id' => 99999,
                'jenis' => 'invalid',
                'jumlah_kg' => 0,
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['success', 'message', 'errors' => ['tanggal_transaksi', 'gudang_id', 'jenis_beras_id', 'jenis', 'jumlah_kg']]);

        $this->withToken($this->pengurus->api_token)
            ->getJson('/api/transaksi-beras/999999')
            ->assertNotFound()
            ->assertJsonStructure(['success', 'message', 'errors'])
            ->assertJsonPath('success', false);

        $this->withToken($this->pengurus->api_token)
            ->getJson('/api/transaksi-beras/abc')
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $this->withToken($this->pengurus->api_token)
            ->putJson('/api/transaksi-beras/999999', ['jumlah_kg' => 10])
            ->assertNotFound()
            ->assertJsonPath('success', false);

        $this->withToken($this->pengurus->api_token)
            ->deleteJson('/api/transaksi-beras/999999')
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_web_transaksi_page_allows_all_roles_and_hides_write_controls_for_readonly(): void
    {
        $this->actingAs($this->pengurus)
            ->get('/pengurus/transaksi')
            ->assertOk()
            ->assertSee('id="form-trx"', false)
            ->assertSee('Simpan Transaksi')
            ->assertSee('panel-verifikasi-anggota5', false);

        $this->actingAs($this->admin)
            ->get('/pengurus/transaksi')
            ->assertOk()
            ->assertDontSee('id="form-trx"', false)
            ->assertDontSee('Simpan Transaksi')
            ->assertSee('Mode Audit (Read-Only)')
            ->assertSee('panel-verifikasi-anggota5', false);

        $this->actingAs($this->petani)
            ->get('/pengurus/transaksi')
            ->assertOk()
            ->assertDontSee('id="form-trx"', false)
            ->assertDontSee('Simpan Transaksi')
            ->assertSee('Riwayat Pribadi (Read-Only)')
            ->assertDontSee('panel-verifikasi-anggota5', false);
    }
}

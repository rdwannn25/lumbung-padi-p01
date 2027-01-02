<?php

namespace Tests\Feature;

use App\Models\Gudang;
use App\Models\JenisBeras;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Anggota5FarmerCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $petani;

    private User $petaniLain;

    private User $pengurus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->petani = User::where('email', 'petani@lumbung.desa.id')->firstOrFail();
        $this->petaniLain = User::where('email', 'siti.rahma@lumbung.desa.id')->firstOrFail();
        $this->pengurus = User::where('email', 'pengurus@lumbung.desa.id')->firstOrFail();
    }

    public function test_farmer_can_crud_pending_grain_deposit_with_ownership_and_status_guards(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $ir64 = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();
        $inpari = JenisBeras::where('kode_jenis', 'BRS-04')->firstOrFail();

        // CREATE
        $createRes = $this->withToken($this->petani->api_token)
            ->postJson('/api/setoran-gabah', [
                'deposit_date' => '2026-12-24',
                'warehouse_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'estimated_gabah_kg' => 200,
                'land_location_note' => 'Blok Timur',
            ])
            ->assertCreated()
            ->assertJsonPath('data.warehouse_id', $gdg01->id)
            ->assertJsonPath('data.estimated_gabah_kg', 200);

        $depositId = $createRes->json('data.id');

        // Ownership guard: other farmer cannot update or delete
        $this->withToken($this->petaniLain->api_token)
            ->putJson("/api/setoran-gabah/{$depositId}", [
                'deposit_date' => '2026-12-25',
                'jenis_beras_id' => $inpari->id,
                'estimated_gabah_kg' => 300,
            ])
            ->assertForbidden();

        $this->withToken($this->petaniLain->api_token)
            ->deleteJson("/api/setoran-gabah/{$depositId}")
            ->assertForbidden();

        // UPDATE
        $this->withToken($this->petani->api_token)
            ->putJson("/api/setoran-gabah/{$depositId}", [
                'deposit_date' => '2026-12-25',
                'warehouse_id' => $gdg01->id,
                'jenis_beras_id' => $inpari->id,
                'estimated_gabah_kg' => 275,
                'land_location_note' => 'Blok Barat Revisi',
            ])
            ->assertOk()
            ->assertJsonPath('data.warehouse_id', $gdg01->id)
            ->assertJsonPath('data.jenis_beras_id', $inpari->id)
            ->assertJsonPath('data.estimated_gabah_kg', 275);

        // Cannot edit or delete milled deposit
        $milledId = $this->petani->grainDeposits()->where('status', 'Selesai Digiling')->firstOrFail()->id;
        $this->withToken($this->petani->api_token)
            ->putJson("/api/setoran-gabah/{$milledId}", [
                'deposit_date' => '2026-12-25',
                'jenis_beras_id' => $inpari->id,
                'estimated_gabah_kg' => 100,
            ])
            ->assertStatus(422);

        $this->withToken($this->petani->api_token)
            ->deleteJson("/api/setoran-gabah/{$milledId}")
            ->assertStatus(422);

        // DELETE pending deposit
        $this->withToken($this->petani->api_token)
            ->deleteJson("/api/setoran-gabah/{$depositId}")
            ->assertOk();

        $this->assertDatabaseMissing('grain_deposits', ['id' => $depositId]);
    }

    public function test_farmer_can_crud_withdrawal_request_with_pending_reservation_recalculation(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $ir64 = JenisBeras::where('kode_jenis', 'BRS-01')->firstOrFail();

        // Budi starts with 640 Kg balance
        $firstRes = $this->withToken($this->petani->api_token)
            ->postJson('/api/penarikan-beras', [
                'warehouse_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'requested_kg' => 400,
                'notes' => 'Konsumsi keluarga 1',
            ])
            ->assertCreated()
            ->assertJsonPath('reserved_pending_kg', 400)
            ->assertJsonPath('available_balance_kg', 240);

        $firstId = $firstRes->json('data.id');

        // Second request exceeding remaining 240 Kg is rejected
        $this->withToken($this->petani->api_token)
            ->postJson('/api/penarikan-beras', [
                'requested_kg' => 300,
                'notes' => 'Melebihi sisa reservasi',
            ])
            ->assertStatus(422);

        // Updating first request from 400 Kg -> 500 Kg succeeds (excludes itself from reservation)
        $this->withToken($this->petani->api_token)
            ->putJson("/api/penarikan-beras/{$firstId}", [
                'warehouse_id' => $gdg01->id,
                'jenis_beras_id' => $ir64->id,
                'requested_kg' => 500,
                'notes' => 'Revisi konsumsi',
            ])
            ->assertOk()
            ->assertJsonPath('data.requested_kg', 500)
            ->assertJsonPath('reserved_pending_kg', 500)
            ->assertJsonPath('available_balance_kg', 140);

        // SHOW own vs other farmer
        $this->withToken($this->petani->api_token)
            ->getJson("/api/penarikan-beras/{$firstId}")
            ->assertOk();

        $this->withToken($this->petaniLain->api_token)
            ->getJson("/api/penarikan-beras/{$firstId}")
            ->assertForbidden();

        // Other farmer cannot update/delete
        $this->withToken($this->petaniLain->api_token)
            ->deleteJson("/api/penarikan-beras/{$firstId}")
            ->assertForbidden();

        // DELETE restores full 640 Kg availability
        $this->withToken($this->petani->api_token)
            ->deleteJson("/api/penarikan-beras/{$firstId}")
            ->assertOk()
            ->assertJsonPath('reserved_pending_kg', 0)
            ->assertJsonPath('available_balance_kg', 640);
    }

    public function test_riwayat_simpanan_endpoint_returns_accurate_running_balance_and_enforces_isolation(): void
    {
        $res = $this->withToken($this->petani->api_token)
            ->getJson('/api/riwayat-simpanan')
            ->assertOk();

        $res->assertJsonPath('farmer_metrics.rice_balance_kg', 640);
        $res->assertJsonPath('data.0.saldo_berjalan_kg', 640);
        $this->assertCount(6, $res->json('data'));

        // Filter only withdrawals still preserves exact running balance of top row (640 Kg)
        $filtered = $this->withToken($this->petani->api_token)
            ->getJson('/api/riwayat-simpanan?jenis=penarikan')
            ->assertOk();

        $this->assertCount(3, $filtered->json('data'));
        $filtered->assertJsonPath('data.0.saldo_berjalan_kg', 640);

        // Petani cannot inspect another farmer's ledger via farmer_id query param
        $attempt = $this->withToken($this->petani->api_token)
            ->getJson('/api/riwayat-simpanan?farmer_id='.$this->petaniLain->id)
            ->assertOk();

        $attempt->assertJsonPath('farmer.id', $this->petani->id);

        // Pengurus can inspect specific farmer ledger
        $this->withToken($this->pengurus->api_token)
            ->getJson('/api/riwayat-simpanan?farmer_id='.$this->petaniLain->id)
            ->assertOk()
            ->assertJsonPath('farmer.id', $this->petaniLain->id);
    }

    private function submissions(): array
    {
        return [
            'setoran-gabah' => [
                'deposit_date' => '2026-12-25',
                'estimated_gabah_kg' => 17,
                'jenis_beras_id' => JenisBeras::firstOrFail()->id,
            ],
            'penarikan-beras' => ['requested_kg' => 5],
        ];
    }

    public function test_farmer_can_only_submit_and_edit_at_assigned_warehouse(): void
    {
        $own = $this->petani->gudang_id;
        $other = Gudang::whereKeyNot($own)->firstOrFail();
        $this->withToken($this->petani->api_token);
        foreach ($this->submissions() as $route => $payload) {
            $uri = '/api/'.$route;
            $this->getJson($uri)->assertOk()->assertJsonCount(1, 'warehouses')->assertJsonPath('warehouses.0.id', $own);
            $wrong = $payload + ['warehouse_id' => $other->id];
            $this->postJson($uri, $wrong)->assertForbidden();
            $id = $this->postJson($uri, $payload)->assertCreated()->assertJsonPath('data.warehouse_id', $own)->json('data.id');
            $this->putJson("$uri/$id", $wrong)->assertForbidden();
            $this->getJson("$uri/$id")->assertOk()->assertJsonPath('data.warehouse_id', $own);
            $this->putJson("$uri/$id", $payload + ['warehouse_id' => null])->assertOk()->assertJsonPath('data.warehouse_id', $own);
        }
    }

    public function test_assignment_change_blocks_stale_forms_and_allows_resubmission(): void
    {
        $own = $this->petani->gudang_id;
        $other = Gudang::whereKeyNot($own)->firstOrFail();
        $this->withToken($this->petani->api_token);
        foreach ($this->submissions() as $route => $payload) {
            $uri = '/api/'.$route;
            $this->petani->update(['gudang_id' => $own]);
            $id = $this->postJson($uri, $payload)->assertCreated()->json('data.id');
            $this->petani->update(['gudang_id' => null]);
            $this->getJson($uri)->assertOk()->assertJsonCount(0, 'warehouses');
            $this->postJson($uri, $payload)->assertForbidden();
            $this->putJson("$uri/$id", $payload)->assertForbidden();
            $this->petani->update(['gudang_id' => $other->id]);
            $this->putJson("$uri/$id", $payload + ['warehouse_id' => $own])->assertForbidden();
            $this->putJson("$uri/$id", $payload)->assertOk()->assertJsonPath('data.warehouse_id', $other->id);
            $this->postJson($uri, $payload)->assertCreated()->assertJsonPath('data.warehouse_id', $other->id);
        }
    }

    public function test_farmer_forms_show_fixed_placement_or_disabled_submit(): void
    {
        $this->actingAs($this->petani);
        $forms = ['/petani/setor-gabah' => 'warehouse_id', '/petani/penarikan-beras' => 'tarik_warehouse_id'];
        foreach ($forms as $url => $key) {
            $this->get($url)->assertOk()->assertSee($this->petani->gudang->nama_gudang)
                ->assertSee('id="'.$key.'" value="'.$this->petani->gudang_id.'"', false)
                ->assertDontSee('<select id="'.$key.'"', false);
        }
        $this->petani->update(['gudang_id' => null]);
        $this->actingAs($this->petani->fresh());
        foreach ($forms as $url => $key) {
            $this->get($url)->assertOk()->assertSee('Hubungi Admin Desa')
                ->assertSee('type="submit" disabled', false);
        }
        $this->get('/petani/riwayat-simpanan')->assertOk();
    }
}

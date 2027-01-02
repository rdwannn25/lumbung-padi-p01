<?php

namespace Tests\Feature;

use App\Models\GrainDeposit;
use App\Models\Gudang;
use App\Models\RiceWithdrawalRequest;
use App\Models\TransaksiBeras;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WarehouseIsolationTest extends TestCase
{
    use RefreshDatabase;

    private User $first;

    private User $second;

    private User $admin;

    private Gudang $one;

    private Gudang $two;

    private User $farmer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->first = User::whereRole('pengurus_lumbung')->firstOrFail();
        $this->admin = User::whereRole('admin_desa')->firstOrFail();
        $this->one = Gudang::whereKodeGudang('GDG-01')->firstOrFail();
        $this->two = Gudang::whereKodeGudang('GDG-02')->firstOrFail();
        $this->farmer = User::whereRole('petani')->whereGudangId($this->two->id)->firstOrFail();
        $this->second = $this->first->replicate();
        $this->second->fill(['email' => 'dua@example.test', 'name' => 'Pengurus Timur', 'api_token' => Str::random(60), 'gudang_id' => $this->two->id])->save();
    }

    public function test_each_manager_only_receives_their_warehouse(): void
    {
        foreach ([[$this->first, $this->one, $this->two], [$this->second, $this->two, $this->one]] as [$actor,$own,$other]) {
            $this->withToken($actor->api_token)->getJson('/api/gudang')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $own->id);
            $this->getJson('/api/gudang?q='.$other->kode_gudang)->assertOk()->assertJsonCount(0, 'data');
            $this->getJson('/api/gudang/'.$other->id)->assertNotFound();
            $this->getJson('/api/rekap')->assertOk()->assertJsonPath('indikator.total_gudang', 1)
                ->assertJsonPath('rekap_gudang.0.kode_gudang', $own->kode_gudang)->assertDontSee($other->kode_gudang);
            foreach (['setoran-gabah', 'penarikan-beras'] as $uri) {
                $this->getJson('/api/'.$uri)->assertOk()->assertJsonCount(1, 'warehouses')->assertJsonPath('warehouses.0.id', $own->id);
            }
        }
        $this->withToken($this->admin->api_token)->getJson('/api/gudang')->assertJsonCount(2, 'data');
        $this->getJson('/api/rekap')->assertJsonPath('indikator.total_gudang', 2);
    }

    public function test_web_dashboard_report_and_farmers_are_local(): void
    {
        $this->actingAs($this->first);
        foreach (['/dashboard', '/pengurus/petani', '/admin/gudang', '/pengurus/transaksi', '/laporan/desa'] as $uri) {
            $this->get($uri)->assertOk()->assertSee($this->one->nama_gudang)
                ->assertDontSee($this->two->nama_gudang)->assertDontSee($this->farmer->name)->assertDontSee('Ganti Peran Demo');
        }
        $this->get('/')->assertRedirect('/dashboard');
        $this->post('/demo/switch-role', ['role' => 'admin_desa'])->assertForbidden();
        $this->get('/admin/pengguna')->assertForbidden();
    }

    public function test_other_warehouse_ids_and_mutations_are_blocked(): void
    {
        $tx = TransaksiBeras::whereGudangId($this->one->id)->firstOrFail();
        $deposit = GrainDeposit::whereWarehouseId($this->one->id)->firstOrFail();
        $withdrawal = RiceWithdrawalRequest::create(['request_code' => 'CHECK01', 'requested_kg' => 3,
            'farmer_id' => $deposit->farmer_id, 'warehouse_id' => $this->one->id]);
        $this->withToken($this->second->api_token);
        foreach (['transaksi', 'transaksi-beras'] as $route) {
            $this->getJson('/api/'.$route.'?include_historical=1')->assertOk()->assertJsonCount(0, 'data');
            $base = '/api/'.$route.'/'.$tx->id;
            $this->getJson($base)->assertNotFound();
            $this->putJson($base, ['jumlah_kg' => 18])->assertNotFound();
            $this->deleteJson($base)->assertNotFound();
            $this->postJson('/api/'.$route, ['gudang_id' => $this->one->id])->assertForbidden();
        }
        $this->getJson('/api/riwayat-simpanan?farmer_id='.$deposit->farmer_id)->assertForbidden();
        foreach (['setoran-gabah' => $deposit->id, 'penarikan-beras' => $withdrawal->id] as $base => $id) {
            $uri = '/api/'.$base.'/'.$id;
            $this->getJson($uri)->assertNotFound();
            $this->deleteJson($uri)->assertNotFound();
            $this->postJson($uri.'/proses', ['action' => 'reject', 'decision_notes' => 'uji', 'notes' => 'uji'])->assertNotFound();
            $this->postJson('/api/'.$base, ['warehouse_id' => $this->one->id])->assertForbidden();
        }
        $this->assertDatabaseHas('transaksi_beras', ['id' => $tx->id, 'jumlah_kg' => $tx->jumlah_kg]);
        $this->assertDatabaseHas('rice_withdrawal_requests', ['id' => $withdrawal->id, 'status' => 'Menunggu Persetujuan']);
    }

    public function test_missing_assignment_denied_until_admin_assigns(): void
    {
        $this->first->update(['gudang_id' => null]);
        $this->actingAs($this->first)->get('/dashboard')->assertForbidden();
        $this->withToken($this->first->api_token)->getJson('/api/rekap')->assertForbidden();
        $this->actingAs($this->admin)->get('/admin/pengguna')->assertOk()->assertSee('Lumbung yang dikelola');
        $this->putJson('/admin/pengguna/'.$this->first->id, [
            'role' => 'pengurus_lumbung', 'name' => $this->first->name, 'email' => $this->first->email, 'gudang_id' => null,
        ])->assertUnprocessable()->assertJsonValidationErrors('gudang_id');
        $this->putJson('/admin/pengguna/'.$this->first->id, [
            'role' => 'pengurus_lumbung', 'name' => $this->first->name, 'email' => $this->first->email, 'gudang_id' => $this->two->id,
        ])->assertOk()->assertJsonPath('data.gudang_id', $this->two->id);
        $this->withToken($this->first->api_token)->getJson('/api/gudang')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id',$this->two->id);
    }
}

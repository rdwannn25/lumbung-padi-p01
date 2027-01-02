<?php

namespace Tests\Feature;

use App\Models\JenisBeras;
use App\Models\RiceWithdrawalRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JenisBerasTest extends TestCase
{
    use RefreshDatabase;

    private const API = '/api/jenis-beras';

    private const PAGE = '/pengurus/jenis-beras';

    private const INPUT = [
        'kode_jenis' => 'UJI-05',
        'nama_jenis' => 'Sintanur',
        'kualitas' => 'Premium',
        'default_yield_rate' => 0.6512,
        'keterangan' => 'Data pengujian',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function account(string $name): User
    {
        return User::where('email', $name.'@lumbung.desa.id')->firstOrFail();
    }

    public function test_login_and_logout_protect_the_variety_page(): void
    {
        $this->get(self::PAGE)->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $credentials = ['email' => $this->account('pengurus')->email, 'password' => 'salah'];
        $this->post('/login', $credentials)->assertSessionHasErrors('email');
        $this->assertGuest();
        $credentials['password'] = 'password';
        $this->post('/login', $credentials)->assertRedirect(self::PAGE);
        $this->get(self::PAGE)->assertOk()->assertSee('id="form-beras"', false);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->get(self::PAGE)->assertRedirect('/login');
    }

    public function test_manager_crud_and_landing_page_follow_database(): void
    {
        $this->withToken($this->account('pengurus')->api_token);
        $id = $this->postJson(self::API, self::INPUT)->assertCreated()
            ->assertJsonPath('success', true)->json('data.id');
        $url = self::API.'/'.$id;
        $this->getJson($url)->assertOk()->assertJsonPath('data.default_yield_rate', 0.6512);
        $this->app['auth']->forgetGuards();
        $this->get('/')->assertOk()->assertSee('Sintanur')->assertSee('value="0.6512"', false);
        $edited = array_replace(self::INPUT, ['default_yield_rate' => 0.7, 'nama_jenis' => 'Sintanur Baru']);
        $this->putJson($url, $edited)->assertOk()->assertJsonPath('data.nama_jenis', 'Sintanur Baru');
        $this->assertDatabaseHas('jenis_beras', $edited);
        $this->app['auth']->forgetGuards();
        $this->get('/')->assertSee('Sintanur Baru')->assertSee('value="0.7"', false);
        $this->deleteJson($url)->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('jenis_beras', ['id' => $id]);
        $this->app['auth']->forgetGuards();
        $this->get('/')->assertDontSee('Sintanur');
        foreach (['GET', 'PUT', 'DELETE'] as $verb) {
            $this->json($verb, $url)->assertNotFound()->assertJsonPath('success', false)
                ->assertJsonStructure(['message', 'errors']);
        }
    }

    public function test_seed_and_combined_search_filters(): void
    {
        $this->withToken($this->account('petani')->api_token);
        foreach (['Ciherang', 'IR64', 'Inpari 32'] as $name) {
            $this->getJson(self::API.'?search='.urlencode($name))->assertOk()->assertJsonCount(1, 'data');
        }
        $this->getJson(self::API.'?search=BRS-04&mutu=Medium')->assertJsonCount(0, 'data');
        $this->getJson(self::API.'?search=BRS-04&mutu=Premium')->assertJsonPath('data.0.default_yield_rate', 0.65);
        $this->getJson(self::API.'?mutu=TidakAda')->assertUnprocessable()->assertJsonValidationErrors('mutu');
    }

    public function test_invalid_varieties_are_rejected_without_a_write(): void
    {
        $this->withToken($this->account('pengurus')->api_token);
        foreach ([0, 0.099, 1.1, 0.65123, null] as $rate) {
            $this->postJson(self::API, array_replace(self::INPUT, ['default_yield_rate' => $rate]))
                ->assertUnprocessable()->assertJsonValidationErrors('default_yield_rate');
        }
        $this->postJson(self::API, ['kode_jenis' => 'BRS-01', 'kualitas' => 'TidakAda'])
            ->assertUnprocessable()->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['kode_jenis', 'nama_jenis', 'kualitas', 'default_yield_rate']);
        $item = JenisBeras::where('kode_jenis', 'BRS-02')->firstOrFail();
        $this->putJson(self::API.'/'.$item->id, array_replace(self::INPUT, ['kode_jenis' => 'BRS-01']))
            ->assertUnprocessable()->assertJsonValidationErrors('kode_jenis');
        $this->assertDatabaseMissing('jenis_beras', ['kode_jenis' => 'UJI-05']);
    }

    public function test_admin_and_farmer_read_but_cannot_write(): void
    {
        $this->getJson(self::API)->assertUnauthorized();
        $item = JenisBeras::firstOrFail();
        $url = self::API.'/'.$item->id;
        foreach (['admin', 'petani'] as $name) {
            $user = $this->account($name);
            $this->actingAs($user)->get(self::PAGE)->assertOk()
                ->assertSee('Jenis Beras')->assertDontSee('id="form-beras"', false);
            $this->withToken($user->api_token)->getJson(self::API)->assertOk();
            $this->getJson($url)->assertOk()->assertJsonPath('data.id', $item->id);
            $this->postJson(self::API, self::INPUT)->assertForbidden()->assertJsonPath('success', false);
            $this->putJson($url, self::INPUT)->assertForbidden();
            $this->deleteJson($url)->assertForbidden();
        }
    }

    public function test_used_varieties_cannot_be_deleted(): void
    {
        $this->withToken($this->account('pengurus')->api_token);
        $item = JenisBeras::create(self::INPUT);
        $withdrawal = RiceWithdrawalRequest::create([
            'request_code' => 'UJI-TARIK-01', 'farmer_id' => $this->account('petani')->id,
            'jenis_beras_id' => $item->id, 'requested_kg' => 2,
        ]);
        foreach ([JenisBeras::has('transaksis')->firstOrFail(), JenisBeras::where('kode_jenis', 'BRS-04')->firstOrFail(), $item] as $used) {
            $this->deleteJson(self::API.'/'.$used->id)->assertUnprocessable()->assertJsonValidationErrors('jenis_beras_id');
            $this->assertModelExists($used);
        }
        $this->assertSame($item->id, $withdrawal->refresh()->jenis_beras_id);
    }
}

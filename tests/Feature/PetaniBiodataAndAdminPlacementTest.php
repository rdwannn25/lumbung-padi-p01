<?php

namespace Tests\Feature;

use App\Models\Gudang;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetaniBiodataAndAdminPlacementTest extends TestCase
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

    public function test_petani_biodata_page_displays_complete_profile_and_lumbung_placement(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();

        $this->actingAs($this->petani)
            ->get(route('petani.profil'))
            ->assertOk()
            ->assertSee('Biodata Petani')
            ->assertSee('PTN-001')
            ->assertSee('081220458811')
            ->assertSee('Blok Sawah Krajan RT 02 / RW 01')
            ->assertSee('0,85 Ha')
            ->assertSee($gdg01->nama_gudang)
            ->assertSee($gdg01->lokasi)
            ->assertSee('Perbarui Biodata');

        // Role lain tidak boleh membuka halaman biodata petani
        $this->actingAs($this->admin)->get(route('petani.profil'))->assertForbidden();
        $this->actingAs($this->pengurus)->get(route('petani.profil'))->assertForbidden();
    }

    public function test_petani_can_update_own_biodata_but_cannot_tamper_restricted_fields(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $gdg02 = Gudang::where('kode_gudang', 'GDG-02')->firstOrFail();

        $this->actingAs($this->petani)
            ->put(route('petani.profil.update'), [
                'name' => 'Budi Santoso Update',
                'no_hp' => '081299998888',
                'kelompok_tani' => 'Poktan Maju Jaya',
                'dusun' => 'Dusun Krajan RT 03',
                'alamat' => 'Blok Selatan Sawah No. 12',
                'luas_lahan' => 1.5,
                // Bidang terlarang yang tidak boleh berubah oleh petani
                'role' => 'admin_desa',
                'gudang_id' => $gdg02->id,
                'kode_petani' => 'HACK-999',
                'status_petani' => 'Nonaktif',
            ])
            ->assertRedirect(route('petani.profil'))
            ->assertSessionHas('success');

        $fresh = $this->petani->fresh();
        $this->assertSame('Budi Santoso Update', $fresh->name);
        $this->assertSame('081299998888', $fresh->no_hp);
        $this->assertSame('Poktan Maju Jaya', $fresh->kelompok_tani);
        $this->assertSame('Dusun Krajan RT 03', $fresh->dusun);
        $this->assertSame('Blok Selatan Sawah No. 12', $fresh->alamat);
        $this->assertSame(1.5, (float) $fresh->luas_lahan);

        // Pastikan field sensitif tetap tidak berubah
        $this->assertSame('petani', $fresh->role);
        $this->assertSame($gdg01->id, $fresh->gudang_id);
        $this->assertSame('PTN-001', $fresh->kode_petani);
        $this->assertSame('Aktif', $fresh->status_petani);

        // Validasi luas_lahan harus > 0
        $this->actingAs($this->petani)
            ->put(route('petani.profil.update'), [
                'name' => 'Budi Santoso',
                'luas_lahan' => 0,
            ])
            ->assertSessionHasErrors(['luas_lahan']);
    }

    public function test_admin_desa_can_view_filter_and_update_petani_biodata_and_lumbung_placement(): void
    {
        $gdg01 = Gudang::where('kode_gudang', 'GDG-01')->firstOrFail();
        $gdg02 = Gudang::where('kode_gudang', 'GDG-02')->firstOrFail();

        // Petani & pengurus dilarang mengakses halaman admin/petani
        $this->actingAs($this->petani)->get(route('admin.petani.index'))->assertForbidden();
        $this->actingAs($this->pengurus)->get(route('admin.petani.index'))->assertForbidden();

        // Admin desa melihat semua 5 petani beserta lumbung penempatannya
        $this->actingAs($this->admin)
            ->get(route('admin.petani.index'))
            ->assertOk()
            ->assertSee('Petani Terdaftar')
            ->assertSee('Budi Santoso')
            ->assertSee('Agus Pratama')
            ->assertSee($gdg01->nama_gudang)
            ->assertSee($gdg02->nama_gudang)
            ->assertSee('PTN-001');

        // Filter berdasarkan lumbung GDG-02 hanya menampilkan Agus Pratama & Rina Wati
        $this->actingAs($this->admin)
            ->get(route('admin.petani.index', ['gudang_id' => $gdg02->id]))
            ->assertOk()
            ->assertSee('Agus Pratama')
            ->assertSee('Rina Wati')
            ->assertDontSee('Budi Santoso');

        // Admin desa memindahkan Budi Santoso ke GDG-02 dan memperbarui biodata
        $this->actingAs($this->admin)
            ->put(route('admin.petani.update', $this->petani), [
                'kode_petani' => 'PTN-001',
                'name' => 'Budi Santoso',
                'gudang_id' => $gdg02->id,
                'no_hp' => '081200001111',
                'kelompok_tani' => 'Poktan Tani Makmur',
                'dusun' => 'Dusun Timur RT 01',
                'alamat' => 'Blok Timur Dekat Lumbung Mawar',
                'luas_lahan' => 1.10,
                'status_petani' => 'Aktif',
            ])
            ->assertRedirect(route('admin.petani.index'))
            ->assertSessionHas('success');

        $fresh = $this->petani->fresh();
        $this->assertSame($gdg02->id, $fresh->gudang_id);
        $this->assertSame('081200001111', $fresh->no_hp);
        $this->assertSame(1.1, (float) $fresh->luas_lahan);

        // Perubahan penempatan langsung tercermin di halaman biodata petani
        $this->actingAs($fresh)
            ->get(route('petani.profil'))
            ->assertOk()
            ->assertSee($gdg02->nama_gudang)
            ->assertSee('081200001111');

        // Validasi penolakan kode duplikat dan admin tidak boleh mengubah user non-petani
        $this->actingAs($this->admin)
            ->put(route('admin.petani.update', $this->petani), [
                'kode_petani' => 'PTN-002',
                'name' => 'Budi Santoso',
                'status_petani' => 'Aktif',
            ])
            ->assertSessionHasErrors(['kode_petani']);

        $this->actingAs($this->admin)
            ->put(route('admin.petani.update', $this->pengurus), [
                'name' => 'Siti Aminah',
                'status_petani' => 'Aktif',
            ])
            ->assertNotFound();

        $this->actingAs($this->petani)
            ->put(route('admin.petani.update', $this->petani), [
                'name' => 'Budi',
                'status_petani' => 'Aktif',
            ])
            ->assertForbidden();
    }

    public function test_admin_pengguna_page_and_crud_enforces_rbac_and_safe_delete(): void
    {
        $this->actingAs($this->petani)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($this->petani)->postJson(route('admin.users.store'), [
            'name' => 'Unauthorized',
            'email' => 'unauth@lumbung.desa.id',
            'role' => 'admin_desa',
        ])->assertForbidden();

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Akun pengguna')
            ->assertSee('Budi Santoso')
            ->assertDontSee('Data contoh.');

        $createRes = $this->actingAs($this->admin)
            ->postJson(route('admin.users.store'), [
                'name' => 'Dedi Kurniawan',
                'email' => 'dedi@lumbung.desa.id',
                'role' => 'petani',
                'poktan' => 'Poktan Sri Rejeki',
            ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Dedi Kurniawan');

        $createdId = $createRes->json('data.id');
        $created = User::findOrFail($createdId);
        $this->assertNotEmpty($created->api_token);

        $this->actingAs($this->admin)
            ->putJson(route('admin.users.update', $createdId), [
                'name' => 'Dedi Kurniawan Edit',
                'email' => 'dedi@lumbung.desa.id',
                'role' => 'pengurus_lumbung',
                'gudang_id' => Gudang::where('kode_gudang', 'GDG-01')->firstOrFail()->id,
                'poktan' => 'Pengurus Unit Lumbung',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', 'pengurus_lumbung');

        // Akun sendiri atau akun yang memiliki transaksi ditolak 422 saat dihapus
        $this->actingAs($this->admin)
            ->deleteJson(route('admin.users.destroy', $this->admin->id))
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->actingAs($this->admin)
            ->deleteJson(route('admin.users.destroy', $this->petani->id))
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        // Akun baru tanpa relasi berhasil dihapus
        $this->actingAs($this->admin)
            ->deleteJson(route('admin.users.destroy', $createdId))
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('users', ['id' => $createdId]);
    }
}

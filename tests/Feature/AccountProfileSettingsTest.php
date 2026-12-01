<?php

namespace Tests\Feature;

use App\Models\Penyalur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountProfileSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_penyalur_dapat_mengakses_dan_mengubah_profil_saya(): void
    {
        $user = User::factory()->create(['role' => 'penyalur']);
        $penyalur = Penyalur::create([
            'user_id' => $user->id,
            'nama_penyalur' => 'PMI Purbalingga',
            'kapasitas_tangki_liter' => 5000,
            'no_telepon' => '0811111111',
            'status' => 'aktif',
        ]);

        $this->actingAs($user)
            ->get(route('account.profile'))
            ->assertStatus(200)
            ->assertSee('PMI Purbalingga');

        $this->actingAs($user)
            ->put(route('account.profile.update'), [
                'nama_penyalur' => 'PMI Purbalingga Unit 2',
                'kapasitas_tangki_liter' => 6000,
                'no_telepon' => '088232388107',
                'status' => 'aktif',
            ])
            ->assertRedirect(route('penyalur.dashboard'));

        $this->assertDatabaseHas('penyalurs', [
            'id' => $penyalur->id,
            'nama_penyalur' => 'PMI Purbalingga Unit 2',
            'kapasitas_tangki_liter' => 6000,
            'no_telepon' => '088232388107',
        ]);
    }

    public function test_pengaturan_akun_mengunci_username_dan_dapat_mengubah_telepon_serta_password(): void
    {
        $user = User::factory()->create([
            'username' => 'penyalur_awal',
            'password' => 'secret123',
            'role' => 'penyalur',
        ]);

        $this->actingAs($user)
            ->get(route('account.settings'))
            ->assertStatus(200)
            ->assertSee('penyalur_awal')
            ->assertSee('Terkunci');

        $this->actingAs($user)
            ->put(route('account.settings.update'), [
                'username' => 'percobaan_ubah_username',
                'phone' => '08123456789',
                'current_password' => 'secret123',
                'password' => 'baru12345',
                'password_confirmation' => 'baru12345',
            ])
            ->assertRedirect(route('penyalur.dashboard'));

        $fresh = $user->fresh();
        $this->assertEquals('penyalur_awal', $fresh->username);
        $this->assertEquals('08123456789', $fresh->phone);
        $this->assertTrue(Hash::check('baru12345', $fresh->password));
    }

    public function test_pengaturan_akun_mewajibkan_nomor_telepon_dan_menolak_sandi_saat_ini_tanpa_sandi_baru(): void
    {
        $user = User::factory()->create([
            'username' => 'pmi_test',
            'phone' => '08111111111',
            'password' => 'secret123',
            'role' => 'penyalur',
        ]);

        // Nomor telepon kosong -> wajib diisi
        $this->actingAs($user)
            ->put(route('account.settings.update'), [
                'phone' => '',
            ])
            ->assertSessionHasErrors(['phone']);

        // Mengisi kata sandi saat ini tanpa kata sandi baru -> ditolak validasi
        $this->actingAs($user)
            ->put(route('account.settings.update'), [
                'phone' => '08111111111',
                'current_password' => 'secret123',
                'password' => '',
                'password_confirmation' => '',
            ])
            ->assertSessionHasErrors(['password']);
    }
}

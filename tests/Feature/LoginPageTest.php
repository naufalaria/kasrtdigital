<?php

namespace Tests\Feature;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_menampilkan_elemen_desain_dan_form_yang_lengkap(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem');
        $response->assertSee('KasRT Digital');
        $response->assertSee('RT 10 / RW 03 Ds. Karangdinoyo');
        $response->assertSee('Karangdinoyo Guyub Rukun');
        $response->assertSee('Portal Warga Resmi');
        $response->assertSee('images/screen.jpeg', false);
        $response->assertSee('name="no_hp"', false);
        $response->assertSee('name="password"', false);
        $response->assertSee('name="remember"', false);
    }

    public function test_pengguna_aktif_dapat_login_dengan_no_hp_dan_password(): void
    {
        Pengaturan::create([
            'nominal_iuran' => 20000,
            'tanggal_jatuh_tempo' => 10,
            'nama_rt' => 'RT 10 / RW 03 Ds. Karangdinoyo',
        ]);

        $user = User::create([
            'name' => 'Siti Aminah',
            'no_hp' => '081234567890',
            'password' => Hash::make('rahasia123'),
            'role' => 'bendahara',
            'aktif' => true,
            'wajib_ganti_password' => false,
        ]);

        $response = $this->post('/login', [
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_menampilkan_pesan_error(): void
    {
        $response = $this->from('/login')->post('/login', [
            'no_hp' => '081234567890',
            'password' => 'salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('no_hp');
    }
}

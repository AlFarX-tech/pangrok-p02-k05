<?php

namespace Tests\Feature;

use App\Models\Komoditas;
use App\Models\Pasar;
use App\Models\PencatatanHarga;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_halaman_web_utama_dan_placeholder_dapat_diakses(): void
    {
        foreach (['/', '/login', '/komoditas', '/pasar', '/pencatatan-harga', '/rekap'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_seeder_mengisi_akun_uji_dan_data_harga_awal(): void
    {
        $this->assertDatabaseHas('users', ['email' => 'petugas@ukri.test', 'role' => 'petugas']);
        $this->assertDatabaseHas('users', ['email' => 'pimpinan@ukri.test', 'role' => 'pimpinan']);
        $this->assertDatabaseHas('komoditas', ['nama_komoditas' => 'Cabai Rawit Merah']);
        $this->assertDatabaseHas('pasars', ['nama_pasar' => 'Pasar Kosambi']);
        $this->assertDatabaseHas('pasars', ['nama_pasar' => 'Pasar Caringin']);

        $kosambi = Pasar::where('nama_pasar', 'Pasar Kosambi')->firstOrFail();
        $caringin = Pasar::where('nama_pasar', 'Pasar Caringin')->firstOrFail();
        $cabai = Komoditas::where('nama_komoditas', 'Cabai Rawit Merah')->firstOrFail();

        $this->assertDatabaseHas('pencatatan_hargas', [
            'pasar_id' => $kosambi->id,
            'komoditas_id' => $cabai->id,
            'harga' => 40000,
        ]);
        $this->assertDatabaseHas('pencatatan_hargas', [
            'pasar_id' => $kosambi->id,
            'komoditas_id' => $cabai->id,
            'harga' => 50000,
        ]);
        $this->assertDatabaseHas('pencatatan_hargas', [
            'pasar_id' => $caringin->id,
            'komoditas_id' => $cabai->id,
            'harga' => 45000,
        ]);
    }

    public function test_login_berhasil_dan_logout_mencabut_token(): void
    {
        $res = $this->postJson('/api/login', [
            'email' => 'petugas@ukri.test',
            'password' => 'password123',
        ])->assertOk()
          ->assertJsonStructure(['message', 'token', 'token_type', 'user' => ['id', 'name', 'email', 'role']]);

        $token = $res->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.role', 'petugas');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/logout')
            ->assertOk();

        // Bersihkan cache guard auth agar permintaan berikutnya benar-benar memeriksa token di DB
        $this->app['auth']->forgetGuards();

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/me')
            ->assertStatus(401);
    }

    public function test_login_gagal_jika_password_salah(): void
    {
        $this->postJson('/api/login', [
            'email' => 'petugas@ukri.test',
            'password' => 'salah-banget',
        ])->assertStatus(401);
    }

    public function test_pimpinan_boleh_baca_tapi_diblokir_403_pada_aksi_tulis_ubah_hapus(): void
    {
        $pimpinan = User::where('email', 'pimpinan@ukri.test')->firstOrFail();
        $token = $pimpinan->createToken('test-pimpinan')->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];

        $komoditas = Komoditas::firstOrFail();
        $pasar = Pasar::firstOrFail();
        $harga = PencatatanHarga::firstOrFail();

        // Boleh GET
        foreach (['/api/komoditas', '/api/pasar', '/api/pencatatan-harga', '/api/rekap'] as $url) {
            $this->withHeaders($headers)->getJson($url)->assertOk();
        }

        // Diblokir 403 untuk POST / PUT / PATCH / DELETE
        $this->withHeaders($headers)->postJson('/api/komoditas', [])->assertStatus(403);
        $this->withHeaders($headers)->putJson('/api/komoditas/'.$komoditas->id, [])->assertStatus(403);
        $this->withHeaders($headers)->deleteJson('/api/komoditas/'.$komoditas->id)->assertStatus(403);

        $this->withHeaders($headers)->postJson('/api/pasar', [])->assertStatus(403);
        $this->withHeaders($headers)->patchJson('/api/pasar/'.$pasar->id, [])->assertStatus(403);
        $this->withHeaders($headers)->deleteJson('/api/pasar/'.$pasar->id)->assertStatus(403);

        $this->withHeaders($headers)->postJson('/api/pencatatan-harga', [])->assertStatus(403);
        $this->withHeaders($headers)->putJson('/api/pencatatan-harga/'.$harga->id, [])->assertStatus(403);
        $this->withHeaders($headers)->deleteJson('/api/pencatatan-harga/'.$harga->id)->assertStatus(403);
    }

    public function test_petugas_lolos_middleware_check_role_pada_endpoint_tulis(): void
    {
        $petugas = User::where('email', 'petugas@ukri.test')->firstOrFail();
        $token = $petugas->createToken('test-petugas')->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];

        // 501 artinya lolos CheckRole dan masuk ke placeholder controller
        $this->withHeaders($headers)->postJson('/api/komoditas', [])->assertStatus(501);
        $this->withHeaders($headers)->postJson('/api/pasar', [])->assertStatus(501);
        $this->withHeaders($headers)->postJson('/api/pencatatan-harga', [])->assertStatus(501);
    }

    public function test_unique_gabungan_pasar_komoditas_tanggal_menolak_duplikat(): void
    {
        $petugas = User::where('email', 'petugas@ukri.test')->firstOrFail();
        $pasar = Pasar::where('nama_pasar', 'Pasar Caringin')->firstOrFail();
        $komoditas = Komoditas::where('nama_komoditas', 'Cabai Rawit Merah')->firstOrFail();

        $this->expectException(QueryException::class);

        PencatatanHarga::create([
            'pasar_id' => $pasar->id,
            'komoditas_id' => $komoditas->id,
            'user_id' => $petugas->id,
            'tanggal' => Carbon::today()->toDateString(),
            'harga' => 46000,
        ]);
    }
}

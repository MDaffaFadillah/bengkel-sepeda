<?php

namespace Tests\Feature;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MasterDanLoginTest extends ServisTestCase
{
    public function test_seeder_relasi_dan_pembatasan_hapus_master(): void
    {
        $this->assertDatabaseCount('kategori_layanan', 3);
        $this->assertDatabaseCount('layanan', 4);
        $rem = KategoriLayanan::where('nama', 'Rem')->firstOrFail();
        $this->assertCount(2, $rem->layanan);
        $this->assertTrue($rem->layanan->first()->kategoriLayanan->is($rem));

        $this->actingAs($this->akun('081000000001'))
            ->from(route('kategori-layanan.index'))
            ->delete(route('kategori-layanan.destroy', $rem))
            ->assertRedirect(route('kategori-layanan.index'))
            ->assertSessionHas('error');
        $this->assertModelExists($rem);
    }

    public function test_tamu_petugas_dan_admin_mendapat_hak_yang_sesuai(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('order-servis.index'))->assertRedirect(route('login'));
        $this->get(route('rekap.cetak'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Nomor HP');

        $this->post(route('login'), ['phone' => '+62 810 0000 0002', 'password' => 'salah'])
            ->assertSessionHasErrors('phone');
        $this->post(route('login'), ['phone' => '+62 810 0000 0002', 'password' => $this->sandiUji()])
            ->assertRedirect(route('rekap.cetak'));
        $this->assertAuthenticatedAs($this->akun());
        $this->get(route('layanan.index'))->assertOk()->assertSee('RM-01')->assertDontSee('Tambah layanan');
        $this->get(route('kategori-layanan.create'))->assertForbidden();
        $this->get(route('pengguna.index'))->assertForbidden();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->actingAs($this->akun('081000000001'));
        $this->get(route('layanan.create'))->assertOk()->assertSee('Penggantian');
        $this->get(route('pengguna.index'))->assertOk()->assertSee('Petugas A');
    }

    public function test_validasi_dan_crud_master(): void
    {
        $this->actingAs($this->akun('081000000001'));
        $this->post(route('kategori-layanan.store'), ['nama' => 'Suspensi'])->assertRedirect(route('kategori-layanan.index'));
        $kategori = KategoriLayanan::where('nama', 'Suspensi')->firstOrFail();
        $this->put(route('kategori-layanan.update', $kategori), ['nama' => 'Suspensi depan'])->assertSessionHasNoErrors();

        $layanan = Layanan::where('kode', 'RM-01')->firstOrFail();
        $data = ['kategori_layanan_id' => $layanan->kategori_layanan_id, 'kode' => 'RM-01', 'nama' => 'Setel rem depan', 'jenis' => 'penyetelan'];
        $this->put(route('layanan.update', $layanan), $data)->assertSessionHasNoErrors();
        $this->assertSame('Setel rem depan', $layanan->fresh()->nama);

        $this->from(route('layanan.edit', $layanan))
            ->put(route('layanan.update', $layanan), array_replace($data, [
                'kategori_layanan_id' => 9999, 'jenis' => 'lain', 'kode' => 'RM-02',
            ]))->assertSessionHasErrors(['kategori_layanan_id', 'jenis', 'kode'])
            ->assertSessionHasInput('nama', 'Setel rem depan');

        $this->post(route('layanan.store'), array_replace($data, [
            'kode' => 'SP-01', 'kategori_layanan_id' => $kategori->id,
        ]))->assertRedirect(route('layanan.index'));
        $baru = Layanan::where('kode', 'SP-01')->firstOrFail();
        $this->delete(route('layanan.destroy', $baru))->assertRedirect(route('layanan.index'));
        $this->assertModelMissing($baru);
        $this->delete(route('kategori-layanan.destroy', $kategori))->assertRedirect(route('kategori-layanan.index'));
        $this->assertModelMissing($kategori);
    }

    public function test_percobaan_login_dibatasi_untuk_variasi_nomor_yang_sama(): void
    {
        for ($percobaan = 0; $percobaan < 5; $percobaan++) {
            $this->post(route('login'), ['phone' => '081000000002', 'password' => 'keliru'])
                ->assertSessionHasErrors(['phone' => 'Nomor HP atau kata sandi salah.']);
        }

        $this->post(route('login'), ['phone' => '+62 810 0000 0002', 'password' => $this->sandiUji()])
            ->assertSessionHasErrors('phone');
        $this->assertGuest();
    }

    public function test_admin_mengelola_akun_dan_mempertahankan_sandi(): void
    {
        $admin = $this->akun('081000000001');
        $this->actingAs($admin);
        $sandiBaru = bin2hex(random_bytes(24));
        $data = [
            'name' => 'Petugas C', 'email' => 'c@bengkel.test', 'phone' => '+62 810 0000 0004',
            'role' => 'petugas', 'password' => $sandiBaru, 'password_confirmation' => $sandiBaru,
        ];
        $this->post(route('pengguna.store'), $data)->assertRedirect(route('pengguna.index'));
        $user = User::where('phone', '081000000004')->firstOrFail();
        $this->assertTrue(Hash::check($data['password'], $user->password));
        $this->put(route('pengguna.update', $user), array_replace($data, [
            'name' => 'Petugas C diperbarui', 'password' => '', 'password_confirmation' => '',
        ]))->assertSessionHasNoErrors();
        $this->assertSame($user->password, $user->fresh()->password);
        $this->put(route('pengguna.update', $admin), [
            'name' => $admin->name, 'email' => $admin->email, 'phone' => $admin->phone,
            'role' => 'petugas', 'password' => '',
        ])->assertSessionHasErrors('role');
        $this->delete(route('pengguna.destroy', $admin))->assertSessionHas('error');
        $this->delete(route('pengguna.destroy', $user))->assertRedirect(route('pengguna.index'));
        $this->assertModelMissing($user);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class ServisTestCase extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private static ?string $sandiSimulasi = null;

    protected function beforeRefreshingDatabase(): void
    {
        config(['bengkel.demo_password' => $this->sandiUji()]);
    }

    protected function sandiUji(): string
    {
        return self::$sandiSimulasi ??= bin2hex(random_bytes(24));
    }

    protected function akun(string $phone = '081000000002'): User
    {
        return User::where('phone', $phone)->firstOrFail();
    }

    protected function payload(string $tanggal = '2026-12-02'): array
    {
        $rem = Layanan::where('kode', 'RM-01')->firstOrFail();
        $kampas = Layanan::where('kode', 'RM-02')->firstOrFail();

        return [
            'tanggal_servis' => $tanggal,
            'kode_sepeda' => 'SPD-0217',
            'kategori_layanan_id' => $rem->kategori_layanan_id,
            'detail' => [
                ['layanan_id' => $rem->id, 'jumlah' => 2, 'tarif_satuan' => 25000],
                ['layanan_id' => $kampas->id, 'jumlah' => 1, 'tarif_satuan' => 75000],
            ],
        ];
    }
}

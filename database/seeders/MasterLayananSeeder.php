<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\Seeder;

class MasterLayananSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Rem', 'RM-01', 'Setel rem', 'penyetelan'],
            ['Rem', 'RM-02', 'Ganti kampas rem', 'penggantian'],
            ['Roda', 'RD-01', 'Setel jari-jari', 'penyetelan'],
            ['Transmisi', 'TR-01', 'Ganti rantai', 'penggantian'],
        ] as [$kategori, $kode, $nama, $jenis]) {
            $induk = KategoriLayanan::firstOrCreate(['nama' => $kategori]);
            Layanan::firstOrCreate(['kode' => $kode], [
                'kategori_layanan_id' => $induk->id,
                'nama' => $nama,
                'jenis' => $jenis,
            ]);
        }
    }
}

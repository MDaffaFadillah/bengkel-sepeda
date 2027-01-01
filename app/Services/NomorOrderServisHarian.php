<?php

namespace App\Services;

use App\Contracts\PembuatNomor;
use Illuminate\Support\Facades\DB;

class NomorOrderServisHarian implements PembuatNomor
{
    public function berikutnya(): string
    {
        $periode = now('Asia/Jakarta')->format('Ymd');
        $counter = DB::table('counter_order_servis');
        $counter->upsert(['periode' => $periode, 'urutan_terakhir' => 0], ['periode'], ['periode']);

        $baris = $counter->where('periode', $periode);
        $urutan = $baris->lockForUpdate()->first()->urutan_terakhir + 1;
        $baris->update(['urutan_terakhir' => $urutan]);

        return sprintf('SRV-%s-%04d', $periode, $urutan);
    }
}

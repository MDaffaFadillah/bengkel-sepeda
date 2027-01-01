<?php

namespace App\Services;

use App\Enums\StatusOrderServis;
use App\Models\KategoriLayanan;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class RekapOrderServis
{
    public function bulanan(string $bulan): Collection
    {
        $awal = CarbonImmutable::createFromFormat('!Y-m', $bulan);
        $akhir = $awal->addMonth();

        $periode = fn (Builder $query) => $query
            ->where('tanggal_servis', '>=', $awal->toDateString())
            ->when($akhir->year <= 9999, fn (Builder $query) => $query->where('tanggal_servis', '<', $akhir->toDateString()));
        $draf = fn (Builder $query) => $periode($query)->where('status', StatusOrderServis::Draf->value);
        $final = fn (Builder $query) => $periode($query)->where('status', StatusOrderServis::Final->value);

        return KategoriLayanan::orderBy('nama')
            ->withCount(['orderServis as jumlah_draf' => $draf, 'orderServis as jumlah_final' => $final])
            ->withSum(['orderServis as total_final' => $final], 'total_biaya')
            ->withAvg(['orderServis as rata_final' => $final], 'total_biaya')
            ->get();
    }
}

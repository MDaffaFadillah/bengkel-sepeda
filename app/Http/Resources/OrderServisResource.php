<?php

namespace App\Http\Resources;

use App\Models\OrderServisDetail;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class OrderServisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor' => $this->nomor,
            'tanggal_servis' => $this->tanggal_servis->toDateString(),
            'kode_sepeda' => $this->kode_sepeda,
            'status' => $this->status->value,
            'total_biaya' => $this->total_biaya,
            'catatan' => $this->catatan,
            'foto_url' => $this->foto ? Storage::disk('public')->url($this->foto) : null,
            'kategori' => $this->whenLoaded('kategoriLayanan', fn () => $this->kategoriLayanan->only(['id', 'nama'])),
            'pencatat' => $this->whenLoaded('pencatat', fn () => $this->pencatat->only(['id', 'name'])),
            'jumlah_baris' => $this->whenCounted('detail'),
            'detail' => $this->whenLoaded('detail', fn () => $this->detail->map(fn (OrderServisDetail $baris) => [
                'layanan' => $baris->layanan->only(['id', 'kode', 'nama']),
                'jumlah' => (int) $baris->jumlah,
                'tarif_satuan' => (int) $baris->tarif_satuan,
                'subtotal' => $baris->subtotal(),
            ])),
        ];
    }
}

<?php

namespace App\Models;

use App\Enums\StatusOrderServis;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderServis extends Model
{
    protected $table = 'order_servis';

    protected $fillable = [
        'nomor', 'tanggal_servis', 'kode_sepeda', 'kategori_layanan_id',
        'user_id', 'catatan', 'status', 'foto', 'total_biaya',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_servis' => 'date',
            'status' => StatusOrderServis::class,
            'total_biaya' => 'integer',
        ];
    }

    public function kategoriLayanan(): BelongsTo
    {
        return $this->belongsTo(KategoriLayanan::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(OrderServisDetail::class);
    }

    #[Scope]
    protected function daftar(Builder $query, ?string $status): void
    {
        $query->with(['kategoriLayanan', 'pencatat'])->withCount('detail')
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest('tanggal_servis')->latest('id');
    }
}

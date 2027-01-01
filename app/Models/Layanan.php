<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    public const JENIS = ['penyetelan' => 'Penyetelan', 'penggantian' => 'Penggantian'];

    protected $table = 'layanan';

    protected $fillable = ['kategori_layanan_id', 'kode', 'nama', 'jenis'];

    public function kategoriLayanan(): BelongsTo
    {
        return $this->belongsTo(KategoriLayanan::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(OrderServisDetail::class);
    }
}

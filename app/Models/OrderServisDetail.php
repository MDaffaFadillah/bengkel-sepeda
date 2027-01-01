<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderServisDetail extends Model
{
    protected $table = 'order_servis_detail';

    protected $fillable = ['layanan_id', 'jumlah', 'tarif_satuan'];

    public function orderServis(): BelongsTo
    {
        return $this->belongsTo(OrderServis::class);
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    public function subtotal(): int
    {
        return $this->jumlah * $this->tarif_satuan;
    }
}

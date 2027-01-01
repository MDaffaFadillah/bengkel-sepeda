<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'phone', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    public const ROLE = ['admin', 'petugas'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'email_verified_at' => 'datetime'];
    }

    public static function normalizePhone(string $raw): string
    {
        $phone = preg_replace('/[^0-9+]/', '', $raw);

        return match (true) {
            str_starts_with($phone, '+62') => '0'.substr($phone, 3),
            str_starts_with($phone, '62') => '0'.substr($phone, 2),
            default => $phone,
        };
    }

    public function orderServis(): HasMany
    {
        return $this->hasMany(OrderServis::class);
    }
}

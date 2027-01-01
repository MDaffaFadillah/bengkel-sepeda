<?php

namespace App\Policies;

use App\Enums\StatusOrderServis;
use App\Models\OrderServis;
use App\Models\User;

class OrderServisPolicy
{
    public function update(User $user, OrderServis $orderServis): bool
    {
        return $this->drafYangDapatDikelola($user, $orderServis);
    }

    public function delete(User $user, OrderServis $orderServis): bool
    {
        return $this->drafYangDapatDikelola($user, $orderServis);
    }

    public function finalkan(User $user, OrderServis $orderServis): bool
    {
        return $this->drafYangDapatDikelola($user, $orderServis);
    }

    private function drafYangDapatDikelola(User $user, OrderServis $orderServis): bool
    {
        return $orderServis->status === StatusOrderServis::Draf
            && ($user->role === 'admin' || $orderServis->user_id === $user->id);
    }
}

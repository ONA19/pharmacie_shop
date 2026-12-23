<?php

namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;

class DeliveryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->isCourier();
    }

    public function view(User $user, Delivery $delivery): bool
    {
        return $user->isStaff()
            || $delivery->courier_id === $user->id
            || $delivery->order?->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Delivery $delivery): bool
    {
        return $user->isStaff() || ($user->isCourier() && $delivery->courier_id === $user->id);
    }
}

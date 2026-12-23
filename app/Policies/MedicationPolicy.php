<?php

namespace App\Policies;

use App\Models\Medication;
use App\Models\User;

class MedicationPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Medication $medication): bool
    {
        return $medication->is_active || ($user?->isStaff() ?? false);
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Medication $medication): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, Medication $medication): bool
    {
        return $user->isAdmin();
    }
}

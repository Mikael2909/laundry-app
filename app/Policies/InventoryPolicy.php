<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryPolicy
{
    use HandlesAuthorization;

    public function view(User $user): bool
    {
        return $user->can('inventory.view');
    }

    public function stockIn(User $user): bool
    {
        return $user->can('inventory.stock-in');
    }

    public function stockOut(User $user): bool
    {
        return $user->can('inventory.stock-out');
    }

    public function manageThreshold(User $user): bool
    {
        return $user->can('inventory.manage-threshold');
    }
}

<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CustomerPolicy
{
    use HandlesAuthorization;

    public function view(User $user): bool
    {
        return $user->can('customer.view');
    }

    public function create(User $user): bool
    {
        return $user->can('customer.create');
    }

    public function update(User $user): bool
    {
        return $user->can('customer.edit');
    }

    public function manageMember(User $user): bool
    {
        return $user->can('customer.manage-member');
    }
}

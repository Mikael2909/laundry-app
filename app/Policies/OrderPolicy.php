<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Order $order): bool
    {
        return $user->can('order.view') || $user->can('order.create');
    }

    public function create(User $user): bool
    {
        return $user->can('order.create');
    }

    public function updateWeight(User $user, Order $order): bool
    {
        return $user->can('order.update-weight');
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->can('order.update-status');
    }

    public function printReceipt(User $user, Order $order): bool
    {
        return $user->can('order.print-receipt');
    }
}

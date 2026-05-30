<?php

namespace App\Policies;

use App\Models\Stack;
use App\Models\User;

class StackPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Stack $stack): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Stack $stack): bool
    {
        return false;
    }

    public function delete(User $user, Stack $stack): bool
    {
        return false;
    }
}

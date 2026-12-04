<?php

namespace App\Policies;

use App\Models\Livre;
use App\Models\User;

class LivrePolicy
{
    public function create(User $user): bool
    {
        return $user->role === User::ROLE_MANAGER;
    }

    public function voter(User $user, Livre $livre): bool
    {
        return $livre->date_lecture === null
            && ! $livre->votes()->where('user_id', $user->id)->exists()
            && ! $user->votes()
                ->whereBetween('date_vote', [now()->startOfMonth(), now()->endOfMonth()])
                ->exists();
    }

    public function update(User $user, Livre $livre): bool
    {
        return $user->role === User::ROLE_MANAGER;
    }

    public function delete(User $user, Livre $livre): bool
    {
        return $user->role === User::ROLE_MANAGER;
    }
}

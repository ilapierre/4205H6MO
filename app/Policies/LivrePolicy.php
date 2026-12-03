<?php

namespace App\Policies;

use App\Models\Livre;
use App\Models\User;

class LivrePolicy
{
    public function create(User $user): bool
    {
        return in_array($user->role, [User::ROLE_MEMBER, User::ROLE_MANAGER], true);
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
        return $livre->user_id === $user->id;
    }

    public function delete(User $user, Livre $livre): bool
    {
        return $this->update($user, $livre);
    }
}

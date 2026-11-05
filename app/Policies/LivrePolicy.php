<?php

namespace App\Policies;

use App\Models\Livre;
use App\Models\User;

class LivrePolicy
{
    public function update(User $user, Livre $livre): bool
    {
        return $livre->user_id === $user->id;
    }

    public function delete(User $user, Livre $livre): bool
    {
        return $this->update($user, $livre);
    }
}

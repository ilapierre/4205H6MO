<?php

namespace App\Policies;

use App\Models\Commentaire;
use App\Models\User;

class CommentairePolicy
{
    public function delete(User $user, Commentaire $commentaire): bool
    {
        return $commentaire->user_id === $user->id
            || $user->role === User::ROLE_MANAGER;
    }
}

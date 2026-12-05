<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vinyl;

class VinylPolicy
{
    public function create(User $user): bool
    {
        return $user->can('createVinyl');
    }

    public function update(User $user, Vinyl $vinyl): bool
    {
        if ($user->can('updateVinyl')) {
            return true;
        }

        return $user->can('updateOwnVinyl')
            && $vinyl->user_id === $user->id;
    }

    public function delete(User $user, Vinyl $vinyl): bool
    {
        return $user->can('deleteVinyl');
    }
}

<?php

namespace App\Policies;

use App\Models\Mission;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ClientMissionPolicy
{
    use HandlesAuthorization;

    /**
     * Avant tout, si l'utilisateur est admin, il peut tout faire.
     */
    public function before(User $user, $ability)
    {
        if ($user->role === 'admin') {
            return true;
        }
    }

    /**
     * Voir la mission.
     */
    public function view(User $user, Mission $mission)
    {
        return $user->id === $mission->user_id;
    }

    /**
     * Créer une mission.
     */
    public function create(User $user)
    {
        // Seuls les clients peuvent créer
        return $user->role === 'client';
    }

    /**
     * Mettre à jour une mission.
     */
    public function update(User $user, Mission $mission)
    {
        return $user->id === $mission->user_id;
    }

    /**
     * Supprimer une mission.
     */
    public function delete(User $user, Mission $mission)
    {
        return $user->id === $mission->user_id;
    }

    /**
     * Restaurer une mission (si soft delete)
     */
    public function restore(User $user, Mission $mission)
    {
        return $user->id === $mission->user_id;
    }

    /**
     * Supprimer définitivement une mission
     */
    public function forceDelete(User $user, Mission $mission)
    {
        return $user->id === $mission->user_id;
    }
}

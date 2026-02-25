<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Conclusion;
use Illuminate\Auth\Access\HandlesAuthorization;

class ConclusionPolicy
{
    use HandlesAuthorization;

    /**
     * Seul le client lié à la mission peut créer une conclusion
     */
    public function create(User $user, Conclusion $conclusion)
    {
        return $user->id === $conclusion->client_id;
    }

    public function update(User $user, Conclusion $conclusion)
    {
        return $user->id === $conclusion->client_id;
    }

    public function view(User $user, Conclusion $conclusion)
    {
        return $user->id === $conclusion->client_id || $user->id === $conclusion->executant_id;
    }
}

<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Paiement;
use Illuminate\Auth\Access\HandlesAuthorization;

class PaiementPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut payer un paiement
     */
    public function payer(User $user, Paiement $paiement)
    {
        // Seul le client qui a créé le paiement peut le payer
        return $user->id === $paiement->client_id;
    }
}

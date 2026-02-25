<?php

namespace App\Providers;

use App\Http\Controllers\ClientMissionController;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Paiement;
use App\Http\Controllers\Controller;
use App\Models\Conclusion;
use App\Models\Mission;
use App\Policies\ConclusionPolicy;
use App\Policies\PaiementPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Paiement::class => PaiementPolicy::class,
        Conclusion::class=>ConclusionPolicy::class,
        Mission::class=>ClientMissionController::class
        // tu peux ajouter d'autres policies ici
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Ici tu dois appeler registerPolicies()
        $this->registerPolicies();

        // Exemple de Gate (optionnel)
        // Gate::define('admin-only', fn($user) => $user->role === 'admin');
    }
}

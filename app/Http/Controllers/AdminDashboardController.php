<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Mission;
use App\Models\Paiement;
use App\Models\Conclusion;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistiques
        $missionsCount = Mission::count();
        $offresCount =Offre::count();
        $paiementsCount = Paiement::count();
        $conclusionsCount = Conclusion::count();

        // Dernières missions
        $recentMissions =Mission::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'missionsCount',
            'offresCount',
            'paiementsCount',
            'conclusionsCount',
            'recentMissions'
        ));
    }
}



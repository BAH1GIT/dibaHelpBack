<?php

namespace Database\Seeders;

use App\Models\Offre;
use App\Models\Paiement;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PaiementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $offre = Offre::with('mission')->get();
        foreach ($offre as $of) {
            if (!$of->mission) {
                continue;
            }

            $mission = $of->mission;
            
            $montant = $of->montant;
            $pourcent_com = 10;
            $commission = ($montant * $pourcent_com) / 100;
            $net_paye = $montant - $commission;
            Paiement::create([
                'mission_id' => $mission->id,
                'offre_id' => $of->id,
                'client_id' => $mission->client_id,
                'liberable' => false,
                'pourcent_com' => $pourcent_com,
                'montant' => $montant,
                'commission' => $commission,
                'net_paye' => $net_paye,
                'status' => 'en_attente',
            ]);
        }
    }
}

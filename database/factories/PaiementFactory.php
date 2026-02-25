<?php

namespace Database\Factories;

use App\Models\Offre;
use App\Models\Paiement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Paiement>
 */
class PaiementFactory extends Factory
{
    protected $model= Paiement::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $offre= Offre::inRandomOrder()->first();
        $mission = $offre ? $offre->mission :null;
        $montant =$offre ? $offre->montant :200;
        $pourcent_com = 10;
        $commission = ($montant*$pourcent_com)/100;
        $net_paye =$montant -$commission;
        return [
            'mission_id'=>$mission ? $mission->id :null,
            'offre_id'=>$offre ? $offre->id :null,
            'client_id'=>$mission ? $mission->client_id : null,
            'liberable'=> $this->faker->boolean(60),
            '$pourcent_com'=>$pourcent_com,
            '$commission'=>$commission,
            'montant'=>$montant,
            '$net_paye'=>$net_paye,
            'status'=>$this->faker->randomElement(['en_attente','payee','refusee'])
        ];
    }
}

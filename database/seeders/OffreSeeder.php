<?php

namespace Database\Seeders;

use App\Models\Offre;
use App\Models\Mission;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OffreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $missions=Mission::all();
       $executants=User::where('role','executant')->get();
       foreach($missions as $m){
        foreach($executants as $ex){
            Offre::factory()->create([
            'mission_id'=>$m->id,
            'executant_id'=>$ex->id,
            'montant'=>rand($m->budget_min , 1000),
            'status'=>'en_attente'
            ]);
        }
       }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Mission;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients=User::where('role','client')->get();
        foreach($clients as $c){
            Mission::factory()->count(3)->create([
                'client_id'=>$c->id,
            ]);
        }
    }
}

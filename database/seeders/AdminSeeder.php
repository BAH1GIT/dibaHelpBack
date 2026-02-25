<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       User::create([
        'name'=>'adminUser',
        'email'=>'adminUser'.time().'@gmail.com',
        'phone'=>'772234343',
        'role'=>'admin',
        'password'=>Hash::make('123admin'),
        'city'=>'dakar',
        'longitude'=>-17.4676869,
        'latitude'=>14.716770,
       ]);
    }
}

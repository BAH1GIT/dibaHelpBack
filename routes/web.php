<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ConclusionController;
use App\Http\Controllers\ClientMissionController;
use App\Http\Controllers\Offre\ExecutantOffreController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'client') {
        return redirect()->route('missions.index');
    }

    if ($user->role === 'executant') {
        return redirect()->route('offres.index');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// PROFIL
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('missions', ClientMissionController::class);
    Route::resource('offres', ExecutantOffreController::class);
    Route::resource('paiements', PaiementController::class);
    Route::resource('conclusions', ConclusionController::class);
});


// CLIENT
Route::middleware(['auth', 'client'])->group(function () {
    Route::resource('missions', ClientMissionController::class);
    Route::resource('conclusions', ConclusionController::class);

    Route::get('missions/{client}/offres', [ExecutantOffreController::class, 'index'])->name('offres.index');
    Route::get('missions/{client}/paiements', [PaiementController::class, 'index'])->name('paiements.index');
});


// EXECUTANT
Route::middleware(['auth','executant'])->group(function(){
    Route::resource('offres', ExecutantOffreController::class);
});


// ACTION DE PAIEMENT (client)
Route::post('paiements/{paiement}/payer', [PaiementController::class, 'payer'])
    ->middleware(['auth', 'client'])
    ->name('paiements.payer');

require __DIR__ . '/auth.php';
    
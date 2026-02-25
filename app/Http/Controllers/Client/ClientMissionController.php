<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreMissionRequest;
use App\Http\Requests\UpdateMissionRequest;

class ClientMissionController extends Controller
{
    public function index()
    {
            
    if (Auth::user()->role === 'admin') {
        $missions = Mission::all(); // Admin voit toutes les missions
    } else {
        $missions = Auth::user()->missions; // Client voit seulement ses missions
    }

    return view(
        Auth::user()->role === 'admin' ? 'admin.missions.index' : 'missions.index',
        compact('missions')
    );
    }

    public function create()
    {
        return view('missions.create');
    }

    public function store(StoreMissionRequest $request)
    {

        Mission::create($request->validated());

        return redirect()->route('missions.index')
            ->with('success', 'Mission créée avec succès !');
    }

    public function show(Mission $mission)
    {
        $mission->load('missions.offre');
        return view('missions.show', compact('mission'));
    }

    public function edit(Mission $mission)
    {
        return view('missions.edit', compact('mission'));
    }

    public function update(UpdateMissionRequest $request, Mission $mission)
    {
        $mission->update($request->validated());

        return redirect()->route('missions.index')
            ->with('success', 'Mission mise à jour !');
    }

    public function destroy(Mission $mission)
    {

        $mission->delete();

        return redirect()->route('missions.index')
            ->with('success', 'Mission supprimée !');
    }

   
}

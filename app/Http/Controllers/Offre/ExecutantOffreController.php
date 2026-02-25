<?php

namespace App\Http\Controllers\Offre;

use App\Models\Offre;

use App\Models\Mission;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UpdateOffreRequest;

class ExecutantOffreController extends Controller

{
    public function index()
{
    $offres = Offre::with('mission')
                   ->where('executant_id', Auth::id())
                   ->orderBy('created_at', 'desc')
                   ->get();

    return view('offres.index', compact('offres'));
}


   public function create()
{
    // Récupère les missions ouvertes
    $missions = Mission::where('status', 'reception_offre')->get();

    return view('offres.create', compact('missions'));
}


    public function store(Request $request, Mission $mission)
    {

        $data = $request->validated();
        $data['mission_id'] = $mission->id;
        $data['executant_id'] = Auth::id();

        Offre::create($data);

        return redirect()->route('offres.index')
            ->with('success', 'Offre envoyée avec succès !');
    }

    public function show(Offre $offre)
    {
        return view('offres.show', compact('offre'));
    }

    public function edit(Offre $offre)
    {

        if ($offre->mission->status !== 'en_attente' || $offre->mission->status !== 'reception_offre') {
            return back()->with('error', "Impossible de modifier une offre déjà acceptée/refusée.");
        }

        return view('offres.edit', compact('offre'));
    }

    public function update(UpdateOffreRequest $request, Offre $offre)
    {
       
        $offre->update($request->only(['montant','message']));

        return redirect()->route('offres.index')
            ->with('success', 'Offre mise à jour !');
    }

    public function destroy(Offre $offre)
    {
        $this->authorizeOffer($offre);

        if ($offre->status !== 'en_attente') {
            return back()->with('error', "Impossible de supprimer cette offre.");
        }

        $offre->delete();

        return redirect()->route('offres.index')
            ->with('success', 'Offre supprimée !');
    }

    private function authorizeOffer(Offre $offre)
    {
        if ($offre->executant_id != Auth::id()) {
            abort(403, 'Accès interdit');
        }
    }
}

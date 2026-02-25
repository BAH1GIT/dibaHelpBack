<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Offre;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    /**
     * Liste des paiements du client connecté
     */
    public function index(){

        $paiements = Paiement::where('client_id', Auth::id())
                             ->with(['mission', 'executant'])
                               ->orderByDesc('created_at')
                             ->get();

        return view('paiements.index', compact('paiements'));
    }

    public function indexExecutant(){
        $paiements=Paiement::with('mission','client')
                            ->where('executant_id',Auth::id())
                            ->orderByDesc('created_at')
                            ->get();
        return view('paiements.index_executant',compact('paiements'));
    }

    /**
     * Formulaire de paiement pour une Offre
     */
    public function create(Offre $offre)
    {
        $mission = $offre->mission;

        return view('paiements.create', compact('mission', 'offre'));
    }

    /**
     * Enregistrer un paiement
     */
    public function store(Request $request, Offre $offre)
    {
        $request->validate([
            'pourcent_com' => 'required|numeric|min:0|max:100',
        ]);

        $mission = $offre->mission;
        $client = Auth::id();

        // Montant basé sur l’offre
        $montant = $offre->montant;

        // Calculs automatiques
        $commission = ($montant * $request->pourcent_com) / 100;
        $net = $montant - $commission;

        Paiement::create([
            'mission_id'   => $mission->id,
            'offre_id'     => $offre->id,
            'client_id'    => $client,
            'liberable'    => false,
            'pourcent_com' => $request->pourcent_com,
            'montant'      => $montant,
            'commission'   => $commission,
            'net_paye'     => $net,
            'status'       => 'en_attente',
        ]);

        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement enregistré et en attente de traitement.');
    }

    /**
     * Voir un paiement
     */
    public function show(Paiement $paiement)
    {
        $this->authorizeAccess($paiement);
        return view('paiements.show', compact('paiement'));
    }

    /**
     * Le client peut mettre à jour le pourcentage seulement si non traité
     */
    public function edit(Paiement $paiement)
    {
        $this->authorizeAccess($paiement);

        if ($paiement->status !== 'en_attente') {
            return back()->with('error', 'Impossible de modifier ce paiement.');
        }

        return view('paiements.edit', compact('paiement'));
    }

    /**
     * Mise à jour d’un paiement
     */
    public function update(Request $request, Paiement $paiement)
    {
        $this->authorizeAccess($paiement);

        $request->validate([
            'pourcent_com' => 'required|numeric|min:0|max:100',
        ]);

        // recalcul
        $commission = ($paiement->montant * $request->pourcent_com) / 100;
        $net = $paiement->montant - $commission;

        $paiement->update([
            'pourcent_com' => $request->pourcent_com,
            'commission'   => $commission,
            'net_paye'     => $net,
        ]);

        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement mis à jour.');
    }

    /**
     * Suppression (si non traité)
     */
    public function destroy(Paiement $paiement)
    {
        $this->authorizeAccess($paiement);

        if ($paiement->status !== 'en_attente') {
            return back()->with('error', 'Impossible de supprimer ce paiement.');
        }

        $paiement->delete();

        return redirect()->route('paiements.index')
                         ->with('success', 'Paiement supprimé.');
    }


    public function payer(Paiement $paiement)
{
    // $this->authorize('payer', $paiement); // Policy : client seulement

    if($paiement->mission->status !== 'attribuer') {
        return redirect()->back()->with('error', 'Le paiement est bloqué tant que la mission n’est pas attribuée.');
    }

    $paiement->update(['status' => 'effectue']);

    return redirect()->back()->with('success', 'Paiement effectué avec succès !');
}


    /**
     * Empêche un utilisateur d’accéder aux paiements d’un autre
     */
    private function authorizeAccess(Paiement $paiement)
    {
        if ($paiement->client_id !== Auth::id()) {
            abort(403, 'Accès interdit');
        }
    }
}
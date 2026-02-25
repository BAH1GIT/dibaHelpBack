<?php

namespace App\Http\Controllers;

use App\Models\Conclusion;
use App\Models\Mission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConclusionController extends Controller
{
    /**
     * Liste des conclusions pour le client ou l’exécutant
     */
    public function index()
    {
        $userId = Auth::id();

        // Toutes les conclusions où l'utilisateur est exécutant ou client
        $conclusions = Conclusion::where('client_id', $userId)
            ->orWhere('executant_id', $userId)
            ->with('mission', 'executant', 'client')
            ->get();

        return view('conclusions.index', compact('conclusions'));
    }

    /**
     * Formulaire de création d’une conclusion (par le client)
     */
    public function create(Mission $mission)
    {
        // Vérifier que le client est bien le propriétaire
        if ($mission->client_id != Auth::id()) {
            abort(403, 'Accès interdit');
        }

        return view('conclusions.create', compact('mission'));
    }

    /**
     * Stocker une nouvelle conclusion
     */
    public function store(Request $request, Mission $mission)
    {
        if ($mission->client_id != Auth::id()) {
            abort(403, 'Accès interdit');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Conclusion::create([
            'mission_id' => $mission->id,
            'executant_id' => $mission->executant_id ?? 0, // ou récupérer l'exécutant de la mission
            'client_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'validate' => false,
        ]);

        return redirect()->route('conclusions.index')
                         ->with('success', 'Conclusion créée avec succès !');
    }

    /**
     * Afficher une conclusion
     */
    public function show(Conclusion $conclusion)
    {
        $this->authorizeAccess($conclusion);
        return view('conclusions.show', compact('conclusion'));
    }

    /**
     * Formulaire pour éditer une conclusion (avant validation)
     */
    public function edit(Conclusion $conclusion)
    {
        $this->authorizeAccess($conclusion);

        if ($conclusion->validate) {
            return back()->with('error', 'Impossible de modifier une conclusion validée.');
        }

        return view('conclusions.edit', compact('conclusion'));
    }

    /**
     * Mise à jour d’une conclusion
     */
    public function update(Request $request, Conclusion $conclusion)
    {
        $this->authorizeAccess($conclusion);

        if ($conclusion->validate) {
            return back()->with('error', 'Impossible de modifier une conclusion validée.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $conclusion->update($request->only(['rating', 'comment']));

        return redirect()->route('conclusions.index')
                         ->with('success', 'Conclusion mise à jour.');
    }

    /**
     * Validation de la conclusion par le client
     */
    public function validateConclusion(Conclusion $conclusion)
    {
        if ($conclusion->client_id != Auth::id()) {
            abort(403, 'Accès interdit');
        }

        $conclusion->update(['validate' => true]);

        return redirect()->route('conclusions.index')
                         ->with('success', 'Conclusion validée.');
    }

    /**
     * Supprimer une conclusion (si non validée)
     */
    public function destroy(Conclusion $conclusion)
    {
        $this->authorizeAccess($conclusion);

        if ($conclusion->validate) {
            return back()->with('error', 'Impossible de supprimer une conclusion validée.');
        }

        $conclusion->delete();

        return redirect()->route('conclusions.index')
                         ->with('success', 'Conclusion supprimée.');
    }

    /**
     * Autorisation pour accéder à la conclusion
     */
    private function authorizeAccess(Conclusion $conclusion)
    {
        $userId = Auth::id();
        if ($conclusion->client_id != $userId && $conclusion->executant_id != $userId) {
            abort(403, 'Accès interdit');
        }
    }
}

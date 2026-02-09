<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    /**
     * Afficher la liste des techniciens
     */
    public function index()
    {
        $techniciens = Technicien::withCount('reparations')
            ->orderBy('nom')
            ->paginate(15);

        return view('techniciens.index', compact('techniciens'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('techniciens.create');
    }

    /**
     * Enregistrer un nouveau technicien
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
        ]);

        Technicien::create($validated);

        return redirect()->route('techniciens.index')
            ->with('success', 'Technicien ajouté avec succès.');
    }

    /**
     * Afficher les détails d'un technicien
     */
    public function show(Technicien $technicien)
    {
        $technicien->load(['reparations' => function($query) {
            $query->with('vehicule')->orderBy('date', 'desc');
        }]);

        // Statistiques du technicien
        $stats = [
            'total_reparations' => $technicien->reparations->count(),
            'duree_totale' => $technicien->reparations->sum('duree_main_oeuvre'),
            'reparations_mois' => $technicien->reparations()
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count(),
        ];

        return view('techniciens.show', compact('technicien', 'stats'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Technicien $technicien)
    {
        return view('techniciens.edit', compact('technicien'));
    }

    /**
     * Mettre à jour un technicien
     */
    public function update(Request $request, Technicien $technicien)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
        ]);

        $technicien->update($validated);

        return redirect()->route('techniciens.show', $technicien)
            ->with('success', 'Technicien modifié avec succès.');
    }

    /**
     * Supprimer un technicien
     */
    public function destroy(Technicien $technicien)
    {
        $nom = $technicien->nom_complet;
        $technicien->delete();

        return redirect()->route('techniciens.index')
            ->with('success', "Le technicien {$nom} a été supprimé avec succès.");
    }
}

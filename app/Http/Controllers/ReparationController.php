<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Vehicle;
use App\Models\Technicien;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    /**
     * Afficher la liste des réparations
     */
    public function index(Request $request)
    {
        $query = Reparation::with(['vehicule', 'technicien']);

        // Filtrer par véhicule si demandé
        if ($request->has('vehicule_id') && $request->vehicule_id) {
            $query->where('vehicule_id', $request->vehicule_id);
        }

        // Filtrer par technicien si demandé
        if ($request->has('technicien_id') && $request->technicien_id) {
            $query->where('technicien_id', $request->technicien_id);
        }

        $reparations = $query->orderBy('date', 'desc')
            ->paginate(15);

        // Pour les filtres dans la vue
        $vehicules = Vehicle::orderBy('immatriculation')->get();
        $techniciens = Technicien::orderBy('nom')->get();

        return view('reparations.index', compact('reparations', 'vehicules', 'techniciens'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create(Request $request)
    {
        $vehicules = Vehicle::orderBy('immatriculation')->get();
        $techniciens = Technicien::orderBy('nom')->get();
        
        // Pré-sélectionner un véhicule si passé en paramètre
        $vehicule_id = $request->get('vehicule_id');

        return view('reparations.create', compact('vehicules', 'techniciens', 'vehicule_id'));
    }

    /**
     * Enregistrer une nouvelle réparation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicles,id',
            'technicien_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer|min:0',
            'objet_reparation' => 'required|string',
        ], [
            'vehicule_id.required' => 'Vous devez sélectionner un véhicule.',
            'vehicule_id.exists' => 'Le véhicule sélectionné n\'existe pas.',
            'technicien_id.exists' => 'Le technicien sélectionné n\'existe pas.',
            'date.required' => 'La date est obligatoire.',
            'date.date' => 'La date n\'est pas valide.',
            'duree_main_oeuvre.integer' => 'La durée doit être un nombre entier.',
            'duree_main_oeuvre.min' => 'La durée ne peut pas être négative.',
            'objet_reparation.required' => 'L\'objet de la réparation est obligatoire.',
        ]);

        Reparation::create($validated);

        return redirect()->route('reparations.index')
            ->with('success', 'Réparation enregistrée avec succès.');
    }

    /**
     * Afficher les détails d'une réparation
     */
    public function show(Reparation $reparation)
    {
        $reparation->load(['vehicule', 'technicien']);
        
        return view('reparations.show', compact('reparation'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Reparation $reparation)
    {
        $vehicules = Vehicle::orderBy('immatriculation')->get();
        $techniciens = Technicien::orderBy('nom')->get();

        return view('reparations.edit', compact('reparation', 'vehicules', 'techniciens'));
    }

    /**
     * Mettre à jour une réparation
     */
    public function update(Request $request, Reparation $reparation)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicles,id',
            'technicien_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer|min:0',
            'objet_reparation' => 'required|string',
        ], [
            'vehicule_id.required' => 'Vous devez sélectionner un véhicule.',
            'vehicule_id.exists' => 'Le véhicule sélectionné n\'existe pas.',
            'technicien_id.exists' => 'Le technicien sélectionné n\'existe pas.',
            'date.required' => 'La date est obligatoire.',
            'date.date' => 'La date n\'est pas valide.',
            'duree_main_oeuvre.integer' => 'La durée doit être un nombre entier.',
            'duree_main_oeuvre.min' => 'La durée ne peut pas être négative.',
            'objet_reparation.required' => 'L\'objet de la réparation est obligatoire.',
        ]);

        $reparation->update($validated);

        return redirect()->route('reparations.show', $reparation)
            ->with('success', 'Réparation modifiée avec succès.');
    }

    /**
     * Supprimer une réparation
     */
    public function destroy(Reparation $reparation)
    {
        $reparation->delete();

        return redirect()->route('reparations.index')
            ->with('success', 'Réparation supprimée avec succès.');
    }
}

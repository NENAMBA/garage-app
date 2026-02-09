<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Afficher la liste des véhicules
     */
    public function index()
    {
        $vehicles = Vehicle::withCount('reparations')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('vehicles.index', compact('vehicles'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('vehicles.create');
    }

    /**
     * Enregistrer un nouveau véhicule
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|max:255|unique:vehicles,immatriculation',
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'couleur' => 'nullable|string|max:255',
            'annee' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'kilometrage' => 'nullable|integer|min:0',
            'carrosserie' => 'nullable|string|max:255',
            'energie' => 'nullable|string|max:255',
            'boite' => 'nullable|string|max:255',
        ], [
            'immatriculation.required' => 'L\'immatriculation est obligatoire.',
            'immatriculation.unique' => 'Cette immatriculation existe déjà.',
            'marque.required' => 'La marque est obligatoire.',
            'modele.required' => 'Le modèle est obligatoire.',
            'annee.min' => 'L\'année doit être supérieure à 1900.',
            'annee.max' => 'L\'année ne peut pas être dans le futur.',
            'kilometrage.min' => 'Le kilométrage ne peut pas être négatif.',
        ]);

        Vehicle::create($validated);

        return redirect()->route('vehicles.index')
            ->with('success', 'Véhicule ajouté avec succès.');
    }

    /**
     * Afficher les détails d'un véhicule
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['reparations' => function($query) {
            $query->with('technicien')->orderBy('date', 'desc');
        }]);

        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    /**
     * Mettre à jour un véhicule
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'immatriculation' => 'required|string|max:255|unique:vehicles,immatriculation,' . $vehicle->id,
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'couleur' => 'nullable|string|max:255',
            'annee' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'kilometrage' => 'nullable|integer|min:0',
            'carrosserie' => 'nullable|string|max:255',
            'energie' => 'nullable|string|max:255',
            'boite' => 'nullable|string|max:255',
        ], [
            'immatriculation.required' => 'L\'immatriculation est obligatoire.',
            'immatriculation.unique' => 'Cette immatriculation existe déjà.',
            'marque.required' => 'La marque est obligatoire.',
            'modele.required' => 'Le modèle est obligatoire.',
            'annee.min' => 'L\'année doit être supérieure à 1900.',
            'annee.max' => 'L\'année ne peut pas être dans le futur.',
            'kilometrage.min' => 'Le kilométrage ne peut pas être négatif.',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Véhicule modifié avec succès.');
    }

    /**
     * Supprimer un véhicule
     */
    public function destroy(Vehicle $vehicle)
    {
        $immatriculation = $vehicle->immatriculation;
        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', "Le véhicule {$immatriculation} a été supprimé avec succès.");
    }
}

@extends('layouts.app')

@section('title', 'Nouveau véhicule')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicles.index') }}">Véhicules</a></li>
                    <li class="breadcrumb-item active">Nouveau</li>
                </ol>
            </div>
            <h4 class="page-title">Nouveau véhicule</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Informations du véhicule</h4>

                <form action="{{ route('vehicles.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Immatriculation -->
                        <div class="col-md-6 mb-3">
                            <label for="immatriculation" class="form-label">Immatriculation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('immatriculation') is-invalid @enderror" 
                                id="immatriculation" name="immatriculation" value="{{ old('immatriculation') }}" 
                                placeholder="Ex: AB-123-CD" required>
                            @error('immatriculation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Marque -->
                        <div class="col-md-6 mb-3">
                            <label for="marque" class="form-label">Marque <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('marque') is-invalid @enderror" 
                                id="marque" name="marque" value="{{ old('marque') }}" 
                                placeholder="Ex: Renault, Peugeot..." required>
                            @error('marque')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Modèle -->
                        <div class="col-md-6 mb-3">
                            <label for="modele" class="form-label">Modèle <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('modele') is-invalid @enderror" 
                                id="modele" name="modele" value="{{ old('modele') }}" 
                                placeholder="Ex: Clio, 308..." required>
                            @error('modele')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Couleur -->
                        <div class="col-md-6 mb-3">
                            <label for="couleur" class="form-label">Couleur</label>
                            <input type="text" class="form-control @error('couleur') is-invalid @enderror" 
                                id="couleur" name="couleur" value="{{ old('couleur') }}" 
                                placeholder="Ex: Rouge, Noir...">
                            @error('couleur')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Année -->
                        <div class="col-md-4 mb-3">
                            <label for="annee" class="form-label">Année</label>
                            <input type="number" class="form-control @error('annee') is-invalid @enderror" 
                                id="annee" name="annee" value="{{ old('annee') }}" 
                                min="1900" max="{{ date('Y') + 1 }}" placeholder="2023">
                            @error('annee')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kilométrage -->
                        <div class="col-md-4 mb-3">
                            <label for="kilometrage" class="form-label">Kilométrage (km)</label>
                            <input type="number" class="form-control @error('kilometrage') is-invalid @enderror" 
                                id="kilometrage" name="kilometrage" value="{{ old('kilometrage') }}" 
                                min="0" placeholder="50000">
                            @error('kilometrage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Carrosserie -->
                        <div class="col-md-4 mb-3">
                            <label for="carrosserie" class="form-label">Carrosserie</label>
                            <select class="form-select @error('carrosserie') is-invalid @enderror" id="carrosserie" name="carrosserie">
                                <option value="">Sélectionner...</option>
                                <option value="berline" {{ old('carrosserie') == 'berline' ? 'selected' : '' }}>Berline</option>
                                <option value="break" {{ old('carrosserie') == 'break' ? 'selected' : '' }}>Break</option>
                                <option value="suv" {{ old('carrosserie') == 'suv' ? 'selected' : '' }}>SUV</option>
                                <option value="citadine" {{ old('carrosserie') == 'citadine' ? 'selected' : '' }}>Citadine</option>
                                <option value="monospace" {{ old('carrosserie') == 'monospace' ? 'selected' : '' }}>Monospace</option>
                                <option value="coupé" {{ old('carrosserie') == 'coupé' ? 'selected' : '' }}>Coupé</option>
                                <option value="cabriolet" {{ old('carrosserie') == 'cabriolet' ? 'selected' : '' }}>Cabriolet</option>
                                <option value="utilitaire" {{ old('carrosserie') == 'utilitaire' ? 'selected' : '' }}>Utilitaire</option>
                            </select>
                            @error('carrosserie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Énergie -->
                        <div class="col-md-6 mb-3">
                            <label for="energie" class="form-label">Type d'énergie</label>
                            <select class="form-select @error('energie') is-invalid @enderror" id="energie" name="energie">
                                <option value="">Sélectionner...</option>
                                <option value="essence" {{ old('energie') == 'essence' ? 'selected' : '' }}>Essence</option>
                                <option value="diesel" {{ old('energie') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="hybride" {{ old('energie') == 'hybride' ? 'selected' : '' }}>Hybride</option>
                                <option value="électrique" {{ old('energie') == 'électrique' ? 'selected' : '' }}>Électrique</option>
                                <option value="gpl" {{ old('energie') == 'gpl' ? 'selected' : '' }}>GPL</option>
                            </select>
                            @error('energie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Boîte -->
                        <div class="col-md-6 mb-3">
                            <label for="boite" class="form-label">Type de boîte</label>
                            <select class="form-select @error('boite') is-invalid @enderror" id="boite" name="boite">
                                <option value="">Sélectionner...</option>
                                <option value="manuelle" {{ old('boite') == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                                <option value="automatique" {{ old('boite') == 'automatique' ? 'selected' : '' }}>Automatique</option>
                            </select>
                            @error('boite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-check me-1"></i> Enregistrer
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Nouvelle réparation')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reparations.index') }}">Réparations</a></li>
                    <li class="breadcrumb-item active">Nouvelle</li>
                </ol>
            </div>
            <h4 class="page-title">Nouvelle réparation</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Informations de la réparation</h4>

                <form action="{{ route('reparations.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <!-- Véhicule -->
                        <div class="col-md-12 mb-3">
                            <label for="vehicule_id" class="form-label">Véhicule <span class="text-danger">*</span></label>
                            <select class="form-select @error('vehicule_id') is-invalid @enderror" id="vehicule_id" name="vehicule_id" required>
                                <option value="">Sélectionner un véhicule...</option>
                                @foreach($vehicules as $vehicule)
                                    <option value="{{ $vehicule->id }}" 
                                        {{ old('vehicule_id', $vehicule_id ?? '') == $vehicule->id ? 'selected' : '' }}>
                                        {{ $vehicule->immatriculation }} - {{ $vehicule->marque }} {{ $vehicule->modele }}
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicule_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Technicien -->
                        <div class="col-md-12 mb-3">
                            <label for="technicien_id" class="form-label">Technicien</label>
                            <select class="form-select @error('technicien_id') is-invalid @enderror" id="technicien_id" name="technicien_id">
                                <option value="">Non assigné</option>
                                @foreach($techniciens as $technicien)
                                    <option value="{{ $technicien->id }}" {{ old('technicien_id') == $technicien->id ? 'selected' : '' }}>
                                        {{ $technicien->nom_complet }}
                                        @if($technicien->specialite)
                                            - {{ $technicien->specialite }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('technicien_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Optionnel - Laissez vide si le technicien n'est pas encore assigné</small>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Date -->
                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">Date de réparation <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Durée -->
                        <div class="col-md-6 mb-3">
                            <label for="duree_main_oeuvre" class="form-label">Durée de main d'œuvre (minutes)</label>
                            <input type="number" class="form-control @error('duree_main_oeuvre') is-invalid @enderror" 
                                id="duree_main_oeuvre" name="duree_main_oeuvre" value="{{ old('duree_main_oeuvre') }}" 
                                min="0" placeholder="Ex: 120">
                            @error('duree_main_oeuvre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Entrez la durée en minutes (ex: 120 pour 2 heures)</small>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Objet de réparation -->
                        <div class="col-md-12 mb-3">
                            <label for="objet_reparation" class="form-label">Objet de la réparation <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('objet_reparation') is-invalid @enderror" 
                                id="objet_reparation" name="objet_reparation" rows="5" required 
                                placeholder="Décrivez en détail les travaux effectués...">{{ old('objet_reparation') }}</textarea>
                            @error('objet_reparation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('reparations.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-warning">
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

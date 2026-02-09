@extends('layouts.app')

@section('title', 'Modifier le technicien')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('techniciens.index') }}">Techniciens</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ol>
            </div>
            <h4 class="page-title">Modifier le technicien</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Informations du technicien</h4>

                <form action="{{ route('techniciens.update', $technicien) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Nom -->
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                id="nom" name="nom" value="{{ old('nom', $technicien->nom) }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Prénom -->
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                                id="prenom" name="prenom" value="{{ old('prenom', $technicien->prenom) }}" required>
                            @error('prenom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Spécialité -->
                        <div class="col-md-12 mb-3">
                            <label for="specialite" class="form-label">Spécialité</label>
                            <select class="form-select @error('specialite') is-invalid @enderror" id="specialite" name="specialite">
                                <option value="">Sélectionner une spécialité...</option>
                                <option value="Mécanique générale" {{ old('specialite', $technicien->specialite) == 'Mécanique générale' ? 'selected' : '' }}>Mécanique générale</option>
                                <option value="Électricité automobile" {{ old('specialite', $technicien->specialite) == 'Électricité automobile' ? 'selected' : '' }}>Électricité automobile</option>
                                <option value="Carrosserie" {{ old('specialite', $technicien->specialite) == 'Carrosserie' ? 'selected' : '' }}>Carrosserie</option>
                                <option value="Peinture" {{ old('specialite', $technicien->specialite) == 'Peinture' ? 'selected' : '' }}>Peinture</option>
                                <option value="Pneumatique" {{ old('specialite', $technicien->specialite) == 'Pneumatique' ? 'selected' : '' }}>Pneumatique</option>
                                <option value="Climatisation" {{ old('specialite', $technicien->specialite) == 'Climatisation' ? 'selected' : '' }}>Climatisation</option>
                                <option value="Diagnostic électronique" {{ old('specialite', $technicien->specialite) == 'Diagnostic électronique' ? 'selected' : '' }}>Diagnostic électronique</option>
                                <option value="Freinage" {{ old('specialite', $technicien->specialite) == 'Freinage' ? 'selected' : '' }}>Freinage</option>
                                <option value="Transmission" {{ old('specialite', $technicien->specialite) == 'Transmission' ? 'selected' : '' }}>Transmission</option>
                                <option value="Polyvalent" {{ old('specialite', $technicien->specialite) == 'Polyvalent' ? 'selected' : '' }}>Polyvalent</option>
                            </select>
                            @error('specialite')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left me-1"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="ti ti-check me-1"></i> Enregistrer les modifications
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

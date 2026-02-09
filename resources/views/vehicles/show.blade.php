@extends('layouts.app')

@section('title', 'Détails du véhicule')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vehicles.index') }}">Véhicules</a></li>
                    <li class="breadcrumb-item active">Détails</li>
                </ol>
            </div>
            <h4 class="page-title">Détails du véhicule</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-8">
        <!-- Informations du véhicule -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="header-title">Informations générales</h4>
                    <div>
                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-warning btn-sm">
                            <i class="ti ti-edit me-1"></i> Modifier
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" 
                            onclick="if(confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')) { document.getElementById('delete-form').submit(); }">
                            <i class="ti ti-trash me-1"></i> Supprimer
                        </button>
                    </div>
                </div>

                <form id="delete-form" action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Immatriculation:</th>
                                <td><strong class="fs-5">{{ $vehicle->immatriculation }}</strong></td>
                            </tr>
                            <tr>
                                <th>Marque:</th>
                                <td>{{ $vehicle->marque }}</td>
                            </tr>
                            <tr>
                                <th>Modèle:</th>
                                <td>{{ $vehicle->modele }}</td>
                            </tr>
                            <tr>
                                <th>Couleur:</th>
                                <td>{{ $vehicle->couleur ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Année:</th>
                                <td>{{ $vehicle->annee ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Kilométrage:</th>
                                <td>
                                    @if($vehicle->kilometrage)
                                        {{ number_format($vehicle->kilometrage, 0, ',', ' ') }} km
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Carrosserie:</th>
                                <td>{{ ucfirst($vehicle->carrosserie ?? '-') }}</td>
                            </tr>
                            <tr>
                                <th>Énergie:</th>
                                <td>
                                    @if($vehicle->energie)
                                        <span class="badge 
                                            @if($vehicle->energie == 'essence') bg-primary
                                            @elseif($vehicle->energie == 'diesel') bg-secondary
                                            @elseif($vehicle->energie == 'hybride') bg-success
                                            @elseif($vehicle->energie == 'électrique') bg-info
                                            @else bg-light text-dark
                                            @endif
                                        ">
                                            {{ ucfirst($vehicle->energie) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Boîte:</th>
                                <td>{{ ucfirst($vehicle->boite ?? '-') }}</td>
                            </tr>
                            <tr>
                                <th>Ajouté le:</th>
                                <td>{{ $vehicle->created_at->format('d/m/Y à H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique des réparations -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="header-title">Historique des réparations ({{ $vehicle->reparations->count() }})</h4>
                    <a href="{{ route('reparations.create', ['vehicule_id' => $vehicle->id]) }}" class="btn btn-primary btn-sm">
                        <i class="ti ti-plus me-1"></i> Nouvelle réparation
                    </a>
                </div>

                @if($vehicle->reparations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Technicien</th>
                                    <th>Durée</th>
                                    <th>Objet</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicle->reparations as $reparation)
                                    <tr>
                                        <td>{{ $reparation->date->format('d/m/Y') }}</td>
                                        <td>
                                            @if($reparation->technicien)
                                                <a href="{{ route('techniciens.show', $reparation->technicien) }}">
                                                    {{ $reparation->technicien->nom_complet }}
                                                </a>
                                            @else
                                                <span class="text-muted">Non assigné</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $reparation->duree_formatee }}</span>
                                        </td>
                                        <td>{{ Str::limit($reparation->objet_reparation, 50) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-sm btn-info" title="Voir">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="ti ti-settings fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Aucune réparation enregistrée pour ce véhicule</p>
                        <a href="{{ route('reparations.create', ['vehicule_id' => $vehicle->id]) }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Ajouter une réparation
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Statistiques</h4>
                
                <div class="mb-3 pb-3 border-bottom">
                    <p class="text-muted mb-1">Total réparations</p>
                    <h3 class="mb-0">{{ $vehicle->reparations->count() }}</h3>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <p class="text-muted mb-1">Durée totale de main d'œuvre</p>
                    <h3 class="mb-0">
                        @php
                            $duree_totale = $vehicle->reparations->sum('duree_main_oeuvre');
                            $heures = floor($duree_totale / 60);
                            $minutes = $duree_totale % 60;
                        @endphp
                        {{ $heures }}h {{ $minutes }}min
                    </h3>
                </div>

                @if($vehicle->reparations->count() > 0)
                    <div class="mb-3">
                        <p class="text-muted mb-1">Dernière réparation</p>
                        <p class="mb-0">
                            <strong>{{ $vehicle->reparations->first()->date->format('d/m/Y') }}</strong>
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Actions rapides</h4>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('reparations.create', ['vehicule_id' => $vehicle->id]) }}" class="btn btn-primary">
                        <i class="ti ti-settings me-1"></i> Nouvelle réparation
                    </a>
                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-warning">
                        <i class="ti ti-edit me-1"></i> Modifier le véhicule
                    </a>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

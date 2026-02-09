@extends('layouts.app')

@section('title', 'Détails du technicien')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('techniciens.index') }}">Techniciens</a></li>
                    <li class="breadcrumb-item active">Détails</li>
                </ol>
            </div>
            <h4 class="page-title">Détails du technicien</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-8">
        <!-- Informations du technicien -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="header-title">Informations générales</h4>
                    <div>
                        <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-warning btn-sm">
                            <i class="ti ti-edit me-1"></i> Modifier
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" 
                            onclick="if(confirm('Êtes-vous sûr de vouloir supprimer ce technicien ?')) { document.getElementById('delete-form').submit(); }">
                            <i class="ti ti-trash me-1"></i> Supprimer
                        </button>
                    </div>
                </div>

                <form id="delete-form" action="{{ route('techniciens.destroy', $technicien) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Nom complet:</th>
                                <td><strong class="fs-5">{{ $technicien->nom_complet }}</strong></td>
                            </tr>
                            <tr>
                                <th>Nom:</th>
                                <td>{{ $technicien->nom }}</td>
                            </tr>
                            <tr>
                                <th>Prénom:</th>
                                <td>{{ $technicien->prenom }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Spécialité:</th>
                                <td>
                                    @if($technicien->specialite)
                                        <span class="badge bg-light text-dark">
                                            {{ $technicien->specialite }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">Polyvalent</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Ajouté le:</th>
                                <td>{{ $technicien->created_at->format('d/m/Y à H:i') }}</td>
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
                    <h4 class="header-title">Réparations effectuées ({{ $technicien->reparations->count() }})</h4>
                </div>

                @if($technicien->reparations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Véhicule</th>
                                    <th>Durée</th>
                                    <th>Objet</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($technicien->reparations as $reparation)
                                    <tr>
                                        <td>{{ $reparation->date->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('vehicles.show', $reparation->vehicule) }}">
                                                {{ $reparation->vehicule->immatriculation }}
                                            </a>
                                            <br>
                                            <small class="text-muted">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</small>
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
                        <p class="text-muted mt-2">Aucune réparation effectuée par ce technicien</p>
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
                    <h3 class="mb-0">{{ $stats['total_reparations'] }}</h3>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <p class="text-muted mb-1">Durée totale de travail</p>
                    <h3 class="mb-0">
                        @php
                            $heures = floor($stats['duree_totale'] / 60);
                            $minutes = $stats['duree_totale'] % 60;
                        @endphp
                        {{ $heures }}h {{ $minutes }}min
                    </h3>
                </div>

                <div class="mb-3">
                    <p class="text-muted mb-1">Réparations ce mois</p>
                    <h3 class="mb-0 text-success">{{ $stats['reparations_mois'] }}</h3>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Actions rapides</h4>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-warning">
                        <i class="ti ti-edit me-1"></i> Modifier le technicien
                    </a>
                    <a href="{{ route('techniciens.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

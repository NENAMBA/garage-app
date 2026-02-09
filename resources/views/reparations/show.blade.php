@extends('layouts.app')

@section('title', 'Détails de la réparation')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reparations.index') }}">Réparations</a></li>
                    <li class="breadcrumb-item active">Détails</li>
                </ol>
            </div>
            <h4 class="page-title">Détails de la réparation</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-lg-8">
        <!-- Informations de la réparation -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="header-title">Informations générales</h4>
                    <div>
                        <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-warning btn-sm">
                            <i class="ti ti-edit me-1"></i> Modifier
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" 
                            onclick="if(confirm('Êtes-vous sûr de vouloir supprimer cette réparation ?')) { document.getElementById('delete-form').submit(); }">
                            <i class="ti ti-trash me-1"></i> Supprimer
                        </button>
                    </div>
                </div>

                <form id="delete-form" action="{{ route('reparations.destroy', $reparation) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Date:</th>
                                <td><strong class="fs-5">{{ $reparation->date->format('d/m/Y') }}</strong></td>
                            </tr>
                            <tr>
                                <th>Véhicule:</th>
                                <td>
                                    <a href="{{ route('vehicles.show', $reparation->vehicule) }}" class="text-body">
                                        {{ $reparation->vehicule->immatriculation }}
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                        {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <th>Technicien:</th>
                                <td>
                                    @if($reparation->technicien)
                                        <a href="{{ route('techniciens.show', $reparation->technicien) }}" class="text-body">
                                            {{ $reparation->technicien->nom_complet }}
                                        </a>
                                        @if($reparation->technicien->specialite)
                                            <br>
                                            <span class="badge bg-light text-dark">
                                                {{ $reparation->technicien->specialite }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Durée:</th>
                                <td>
                                    @if($reparation->duree_main_oeuvre)
                                        <span class="badge bg-info fs-6">{{ $reparation->duree_formatee }}</span>
                                        <br>
                                        <small class="text-muted">{{ $reparation->duree_main_oeuvre }} minutes</small>
                                    @else
                                        <span class="text-muted">Non renseignée</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Enregistrée le:</th>
                                <td>{{ $reparation->created_at->format('d/m/Y à H:i') }}</td>
                            </tr>
                            @if($reparation->updated_at != $reparation->created_at)
                                <tr>
                                    <th>Modifiée le:</th>
                                    <td>{{ $reparation->updated_at->format('d/m/Y à H:i') }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Objet de la réparation -->
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Description des travaux effectués</h4>
                <div class="bg-light p-3 rounded">
                    <p class="mb-0" style="white-space: pre-wrap;">{{ $reparation->objet_reparation }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar avec actions -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Informations du véhicule</h4>
                
                <div class="mb-3">
                    <p class="text-muted mb-1">Immatriculation</p>
                    <h5 class="mb-0">{{ $reparation->vehicule->immatriculation }}</h5>
                </div>

                <div class="mb-3">
                    <p class="text-muted mb-1">Marque & Modèle</p>
                    <h5 class="mb-0">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</h5>
                </div>

                @if($reparation->vehicule->annee)
                    <div class="mb-3">
                        <p class="text-muted mb-1">Année</p>
                        <p class="mb-0">{{ $reparation->vehicule->annee }}</p>
                    </div>
                @endif

                @if($reparation->vehicule->energie)
                    <div class="mb-3">
                        <p class="text-muted mb-1">Énergie</p>
                        <span class="badge 
                            @if($reparation->vehicule->energie == 'essence') bg-primary
                            @elseif($reparation->vehicule->energie == 'diesel') bg-secondary
                            @elseif($reparation->vehicule->energie == 'hybride') bg-success
                            @elseif($reparation->vehicule->energie == 'électrique') bg-info
                            @else bg-light text-dark
                            @endif
                        ">
                            {{ ucfirst($reparation->vehicule->energie) }}
                        </span>
                    </div>
                @endif

                <a href="{{ route('vehicles.show', $reparation->vehicule) }}" class="btn btn-primary btn-sm w-100">
                    <i class="ti ti-car me-1"></i> Voir la fiche du véhicule
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 class="header-title mb-3">Actions rapides</h4>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-warning">
                        <i class="ti ti-edit me-1"></i> Modifier la réparation
                    </a>
                    <a href="{{ route('reparations.index') }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left me-1"></i> Retour à la liste
                    </a>
                    <button type="button" class="btn btn-danger" 
                        onclick="if(confirm('Êtes-vous sûr de vouloir supprimer cette réparation ?')) { document.getElementById('delete-form-2').submit(); }">
                        <i class="ti ti-trash me-1"></i> Supprimer
                    </button>
                </div>

                <form id="delete-form-2" action="{{ route('reparations.destroy', $reparation) }}" method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

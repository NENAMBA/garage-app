@extends('layouts.app')

@section('title', 'Liste des réparations')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Réparations</li>
                </ol>
            </div>
            <h4 class="page-title">Liste des réparations</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="header-title">Toutes les réparations ({{ $reparations->total() }})</h4>
                    <a href="{{ route('reparations.create') }}" class="btn btn-warning">
                        <i class="ti ti-plus me-1"></i> Nouvelle réparation
                    </a>
                </div>

                <!-- Filtres -->
                <form method="GET" action="{{ route('reparations.index') }}" class="mb-3">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label for="vehicule_id" class="form-label">Filtrer par véhicule</label>
                            <select name="vehicule_id" id="vehicule_id" class="form-select">
                                <option value="">Tous les véhicules</option>
                                @foreach($vehicules as $vehicule)
                                    <option value="{{ $vehicule->id }}" {{ request('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
                                        {{ $vehicule->immatriculation }} - {{ $vehicule->marque }} {{ $vehicule->modele }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="technicien_id" class="form-label">Filtrer par technicien</label>
                            <select name="technicien_id" id="technicien_id" class="form-select">
                                <option value="">Tous les techniciens</option>
                                @foreach($techniciens as $technicien)
                                    <option value="{{ $technicien->id }}" {{ request('technicien_id') == $technicien->id ? 'selected' : '' }}>
                                        {{ $technicien->nom_complet }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="ti ti-filter me-1"></i> Filtrer
                            </button>
                        </div>
                    </div>
                </form>

                @if($reparations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Véhicule</th>
                                    <th>Technicien</th>
                                    <th>Durée</th>
                                    <th>Objet</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reparations as $reparation)
                                    <tr>
                                        <td>
                                            <strong>{{ $reparation->date->format('d/m/Y') }}</strong>
                                        </td>
                                        <td>
                                            <a href="{{ route('vehicles.show', $reparation->vehicule) }}" class="text-body">
                                                {{ $reparation->vehicule->immatriculation }}
                                            </a>
                                            <br>
                                            <small class="text-muted">{{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}</small>
                                        </td>
                                        <td>
                                            @if($reparation->technicien)
                                                <a href="{{ route('techniciens.show', $reparation->technicien) }}" class="text-body">
                                                    {{ $reparation->technicien->nom_complet }}
                                                </a>
                                            @else
                                                <span class="text-muted">Non assigné</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $reparation->duree_formatee }}</span>
                                        </td>
                                        <td>{{ Str::limit($reparation->objet_reparation, 60) }}</td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" title="Supprimer" 
                                                    onclick="if(confirm('Êtes-vous sûr de vouloir supprimer cette réparation ?')) { document.getElementById('delete-form-{{ $reparation->id }}').submit(); }">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                            <form id="delete-form-{{ $reparation->id }}" action="{{ route('reparations.destroy', $reparation) }}" method="POST" class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $reparations->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="ti ti-settings fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Aucune réparation enregistrée</p>
                        <a href="{{ route('reparations.create') }}" class="btn btn-warning">
                            <i class="ti ti-plus me-1"></i> Ajouter une réparation
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

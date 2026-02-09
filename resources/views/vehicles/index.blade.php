@extends('layouts.app')

@section('title', 'Liste des véhicules')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Véhicules</li>
                </ol>
            </div>
            <h4 class="page-title">Liste des véhicules</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="header-title">Tous les véhicules ({{ $vehicles->total() }})</h4>
                    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i> Nouveau véhicule
                    </a>
                </div>

                @if($vehicles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Immatriculation</th>
                                    <th>Marque & Modèle</th>
                                    <th>Année</th>
                                    <th>Énergie</th>
                                    <th>Kilométrage</th>
                                    <th>Réparations</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicles as $vehicle)
                                    <tr>
                                        <td>
                                            <strong>{{ $vehicle->immatriculation }}</strong>
                                        </td>
                                        <td>
                                            <div>{{ $vehicle->marque }} {{ $vehicle->modele }}</div>
                                            @if($vehicle->couleur)
                                                <small class="text-muted">{{ $vehicle->couleur }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $vehicle->annee ?? '-' }}</td>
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
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($vehicle->kilometrage)
                                                {{ number_format($vehicle->kilometrage, 0, ',', ' ') }} km
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ $vehicle->reparations_count }} réparation(s)
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" title="Supprimer" 
                                                    onclick="if(confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ? Toutes les réparations associées seront également supprimées.')) { document.getElementById('delete-form-{{ $vehicle->id }}').submit(); }">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                            <form id="delete-form-{{ $vehicle->id }}" action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" class="d-none">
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
                        {{ $vehicles->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="ti ti-car fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Aucun véhicule enregistré</p>
                        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i> Ajouter un véhicule
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

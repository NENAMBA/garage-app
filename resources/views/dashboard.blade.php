@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item active">Tableau de bord</li>
                </ol>
            </div>
            <h4 class="page-title">Tableau de bord</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<!-- Statistiques générales -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar-sm">
                            <span class="avatar-title bg-primary rounded">
                                <i class="ti ti-car fs-3"></i>
                            </span>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1">Véhicules</p>
                        <h4 class="mb-0">{{ $stats['total_vehicules'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar-sm">
                            <span class="avatar-title bg-success rounded">
                                <i class="ti ti-tool fs-3"></i>
                            </span>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1">Techniciens</p>
                        <h4 class="mb-0">{{ $stats['total_techniciens'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar-sm">
                            <span class="avatar-title bg-warning rounded">
                                <i class="ti ti-settings fs-3"></i>
                            </span>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1">Réparations totales</p>
                        <h4 class="mb-0">{{ $stats['total_reparations'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar-sm">
                            <span class="avatar-title bg-info rounded">
                                <i class="ti ti-calendar fs-3"></i>
                            </span>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <p class="text-muted mb-1">Aujourd'hui</p>
                        <h4 class="mb-0">{{ $stats['reparations_aujourdhui'] }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques du mois -->
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="ti ti-chart-bar me-2"></i>Ce mois-ci</h5>
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="text-primary">{{ $stats['reparations_mois'] }}</h3>
                            <p class="text-muted mb-0">Réparations</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="text-success">
                                @php
                                    $heures = floor($stats['duree_totale_mois'] / 60);
                                    $minutes = $stats['duree_totale_mois'] % 60;
                                @endphp
                                {{ $heures }}h{{ $minutes > 0 ? " {$minutes}min" : '' }}
                            </h3>
                            <p class="text-muted mb-0">Main d'œuvre</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="ti ti-battery me-2"></i>Répartition par énergie</h5>
                @if($repartition_energie->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <tbody>
                                @foreach($repartition_energie as $energie)
                                    <tr>
                                        <td>
                                            <span class="badge 
                                                @if($energie->energie == 'essence') bg-primary
                                                @elseif($energie->energie == 'diesel') bg-secondary
                                                @elseif($energie->energie == 'hybride') bg-success
                                                @elseif($energie->energie == 'électrique') bg-info
                                                @else bg-light text-dark
                                                @endif
                                            ">
                                                {{ ucfirst($energie->energie ?? 'Non défini') }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <strong>{{ $energie->total }}</strong> véhicule(s)
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune donnée disponible</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top Techniciens et Réparations récentes -->
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="ti ti-trophy me-2"></i>Top Techniciens du mois</h5>
                @if($top_techniciens->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Technicien</th>
                                    <th>Spécialité</th>
                                    <th class="text-center">Réparations</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($top_techniciens as $index => $technicien)
                                    <tr>
                                        <td>
                                            @if($index === 0)
                                                <i class="ti ti-crown text-warning me-1"></i>
                                            @endif
                                            <a href="{{ route('techniciens.show', $technicien) }}" class="text-body">
                                                {{ $technicien->nom_complet }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ $technicien->specialite ?? 'Polyvalent' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <strong>{{ $technicien->reparations_count }}</strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune réparation ce mois-ci</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="ti ti-clock me-2"></i>Réparations récentes</h5>
                @if($reparations_recentes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Véhicule</th>
                                    <th>Technicien</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reparations_recentes->take(5) as $reparation)
                                    <tr>
                                        <td>
                                            <small>{{ $reparation->date->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('vehicles.show', $reparation->vehicule) }}" class="text-body">
                                                {{ $reparation->vehicule->immatriculation }}
                                            </a>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('reparations.index') }}" class="btn btn-sm btn-primary">
                            Voir toutes les réparations <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    </div>
                @else
                    <p class="text-muted">Aucune réparation enregistrée</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="ti ti-bolt me-2"></i>Actions rapides</h5>
                <div class="row g-2">
                    <div class="col-md-3">
                        <a href="{{ route('vehicles.create') }}" class="btn btn-primary w-100">
                            <i class="ti ti-car me-1"></i> Nouveau véhicule
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('techniciens.create') }}" class="btn btn-success w-100">
                            <i class="ti ti-tool me-1"></i> Nouveau technicien
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('reparations.create') }}" class="btn btn-warning w-100">
                            <i class="ti ti-settings me-1"></i> Nouvelle réparation
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('reparations.index') }}" class="btn btn-info w-100">
                            <i class="ti ti-list me-1"></i> Historique
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Liste des techniciens')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item active">Techniciens</li>
                </ol>
            </div>
            <h4 class="page-title">Liste des techniciens</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="header-title">Tous les techniciens ({{ $techniciens->total() }})</h4>
                    <a href="{{ route('techniciens.create') }}" class="btn btn-success">
                        <i class="ti ti-plus me-1"></i> Nouveau technicien
                    </a>
                </div>

                @if($techniciens->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom complet</th>
                                    <th>Spécialité</th>
                                    <th>Réparations effectuées</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($techniciens as $technicien)
                                    <tr>
                                        <td>
                                            <strong>{{ $technicien->nom_complet }}</strong>
                                        </td>
                                        <td>
                                            @if($technicien->specialite)
                                                <span class="badge bg-light text-dark">
                                                    {{ $technicien->specialite }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">Polyvalent</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $technicien->reparations_count }} réparation(s)
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('techniciens.edit', $technicien) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" title="Supprimer" 
                                                    onclick="if(confirm('Êtes-vous sûr de vouloir supprimer ce technicien ? Les réparations associées ne seront pas supprimées mais le technicien sera retiré.')) { document.getElementById('delete-form-{{ $technicien->id }}').submit(); }">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                            <form id="delete-form-{{ $technicien->id }}" action="{{ route('techniciens.destroy', $technicien) }}" method="POST" class="d-none">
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
                        {{ $techniciens->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="ti ti-tool fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Aucun technicien enregistré</p>
                        <a href="{{ route('techniciens.create') }}" class="btn btn-success">
                            <i class="ti ti-plus me-1"></i> Ajouter un technicien
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

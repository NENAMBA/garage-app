<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Technicien;
use App\Models\Reparation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord
     */
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_vehicules' => Vehicle::count(),
            'total_techniciens' => Technicien::count(),
            'total_reparations' => Reparation::count(),
            'reparations_aujourdhui' => Reparation::aujourdhui()->count(),
            'reparations_mois' => Reparation::duMois()->count(),
            'duree_totale_mois' => Reparation::duMois()->sum('duree_main_oeuvre'),
        ];

        // Réparations récentes (10 dernières)
        $reparations_recentes = Reparation::with(['vehicule', 'technicien'])
            ->orderBy('date', 'desc')
            ->take(10)
            ->get();

        // Top 5 techniciens du mois (par nombre de réparations)
        $top_techniciens = Technicien::withCount([
                'reparations' => function($query) {
                    $query->duMois();
                }
            ])
            ->having('reparations_count', '>', 0)
            ->orderBy('reparations_count', 'desc')
            ->take(5)
            ->get();

        // Répartition des véhicules par type d'énergie
        $repartition_energie = Vehicle::select('energie', DB::raw('count(*) as total'))
            ->whereNotNull('energie')
            ->groupBy('energie')
            ->get();

        return view('dashboard', compact(
            'stats',
            'reparations_recentes',
            'top_techniciens',
            'repartition_energie'
        ));
    }
}

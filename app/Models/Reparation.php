<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reparation extends Model
{
    use HasFactory;

    /**
     * Table associée au modèle
     */
    protected $table = 'reparations';

    /**
     * Les attributs assignables en masse
     */
    protected $fillable = [
        'vehicule_id',
        'technicien_id',
        'date',
        'duree_main_oeuvre',
        'objet_reparation',
    ];

    /**
     * Les attributs à caster
     */
    protected $casts = [
        'date' => 'date',
        'duree_main_oeuvre' => 'integer',
    ];

    /**
     * Relation : Une réparation appartient à un véhicule
     */
    public function vehicule()
    {
        return $this->belongsTo(Vehicle::class, 'vehicule_id');
    }

    /**
     * Relation : Une réparation appartient à un technicien
     */
    public function technicien()
    {
        return $this->belongsTo(Technicien::class, 'technicien_id');
    }

    /**
     * Accesseur pour la durée formatée (heures et minutes)
     */
    public function getDureeFormateeAttribute()
    {
        if (!$this->duree_main_oeuvre) {
            return 'N/A';
        }

        $heures = floor($this->duree_main_oeuvre / 60);
        $minutes = $this->duree_main_oeuvre % 60;
        
        if ($heures > 0) {
            return $minutes > 0 
                ? "{$heures}h {$minutes}min" 
                : "{$heures}h";
        }
        
        return "{$minutes}min";
    }

    /**
     * Accesseur pour la date formatée en français
     */
    public function getDateFormateeAttribute()
    {
        return $this->date ? $this->date->translatedFormat('d F Y') : '';
    }

    /**
     * Scope pour les réparations récentes
     */
    public function scopeRecentes($query, $jours = 30)
    {
        return $query->where('date', '>=', now()->subDays($jours));
    }

    /**
     * Scope pour les réparations d'aujourd'hui
     */
    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date', today());
    }

    /**
     * Scope pour les réparations du mois en cours
     */
    public function scopeDuMois($query)
    {
        return $query->whereMonth('date', now()->month)
                     ->whereYear('date', now()->year);
    }

    /**
     * Scope pour filtrer par véhicule
     */
    public function scopeByVehicule($query, $vehiculeId)
    {
        return $query->where('vehicule_id', $vehiculeId);
    }

    /**
     * Scope pour filtrer par technicien
     */
    public function scopeByTechnicien($query, $technicienId)
    {
        return $query->where('technicien_id', $technicienId);
    }

    /**
     * Scope pour trier par date (plus récent d'abord)
     */
    public function scopePlusRecent($query)
    {
        return $query->orderBy('date', 'desc');
    }
}

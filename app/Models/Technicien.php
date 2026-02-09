<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technicien extends Model
{
    use HasFactory;

    /**
     * Table associée au modèle
     */
    protected $table = 'techniciens';

    /**
     * Les attributs assignables en masse
     */
    protected $fillable = [
        'nom',
        'prenom',
        'specialite',
    ];

    /**
     * Relation : Un technicien a plusieurs réparations
     */
    public function reparations()
    {
        return $this->hasMany(Reparation::class, 'technicien_id');
    }

    /**
     * Accesseur pour le nom complet du technicien
     */
    public function getNomCompletAttribute()
    {
        return "{$this->prenom} {$this->nom}";
    }

    /**
     * Accesseur pour le nombre total de réparations
     */
    public function getNombreReparationsAttribute()
    {
        return $this->reparations()->count();
    }

    /**
     * Accesseur pour la durée totale de travail (en minutes)
     */
    public function getDureeTotaleAttribute()
    {
        return $this->reparations()->sum('duree_main_oeuvre') ?? 0;
    }

    /**
     * Accesseur pour la durée totale formatée (heures et minutes)
     */
    public function getDureeTotaleFormateeAttribute()
    {
        $minutes = $this->duree_totale;
        $heures = floor($minutes / 60);
        $mins = $minutes % 60;
        
        return $heures > 0 
            ? "{$heures}h {$mins}min" 
            : "{$mins}min";
    }

    /**
     * Scope pour filtrer par spécialité
     */
    public function scopeBySpecialite($query, $specialite)
    {
        return $query->where('specialite', $specialite);
    }
}

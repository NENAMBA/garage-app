<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    /**
     * Table associée au modèle
     */
    protected $table = 'vehicles';

    /**
     * Les attributs assignables en masse
     */
    protected $fillable = [
        'immatriculation',
        'marque',
        'modele',
        'couleur',
        'annee',
        'kilometrage',
        'carrosserie',
        'energie',
        'boite',
    ];

    /**
     * Les attributs à caster
     */
    protected $casts = [
        'annee' => 'integer',
        'kilometrage' => 'integer',
    ];

    /**
     * Relation : Un véhicule a plusieurs réparations
     */
    public function reparations()
    {
        return $this->hasMany(Reparation::class, 'vehicule_id');
    }

    /**
     * Accesseur pour le nom complet du véhicule
     */
    public function getNomCompletAttribute()
    {
        return "{$this->marque} {$this->modele}";
    }

    /**
     * Scope pour filtrer par énergie
     */
    public function scopeByEnergie($query, $energie)
    {
        return $query->where('energie', $energie);
    }

    /**
     * Scope pour les véhicules récents
     */
    public function scopeRecents($query, $annee = null)
    {
        $annee = $annee ?? now()->year - 5;
        return $query->where('annee', '>=', $annee);
    }
}

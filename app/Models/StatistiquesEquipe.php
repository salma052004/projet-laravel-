<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatistiquesEquipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipe_id',
        'nombre_membres',
        'nombre_publications_total',
        'nombre_publications_annee',
        'annee',
        'nombre_projets',
        'taux_productivite',
        'repartition_publications_par_type',
        'donnees_analytiques',
    ];

    protected $casts = [
        'taux_productivite' => 'decimal:2',
        'repartition_publications_par_type' => 'array',
        'donnees_analytiques' => 'array',
    ];

    
    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }
}

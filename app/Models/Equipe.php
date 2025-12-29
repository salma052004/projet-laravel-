<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'chef_equipe_id'];

    
    public function chefEquipe()
    {
        return $this->belongsTo(Utilisateur::class, 'chef_equipe_id');
    }

    
    public function membres()
    {
        return $this->hasMany(Utilisateur::class, 'equipe_id');
    }

   
    public function statistiques()
    {
        return $this->hasMany(StatistiquesEquipe::class);
    }

    
    public function statistiquesActuelles()
    {
        return $this->hasOne(StatistiquesEquipe::class)->where('annee', date('Y'));
    }
}

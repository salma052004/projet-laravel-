<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    use HasFactory;
    protected $fillable = ['firstName', 'lastName', 'email', 'password', 'grade', 'equipe_id'];

    
    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }


    public function isAdmin()
    {
        return true;
    }
}

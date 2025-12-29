<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypesPublication extends Model
{
    use HasFactory;

    protected $table = 'types_publications';
    
    protected $fillable = ['nom', 'description'];
}


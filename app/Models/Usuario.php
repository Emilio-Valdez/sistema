<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    // Permite que Laravel guarde datos en estas columnas
    protected $fillable = ['nombre', 'email'];
}
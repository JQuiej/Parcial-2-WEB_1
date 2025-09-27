<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facultad extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    /**
     * Define la relación "tiene muchos" con el modelo Estudiante.
     */
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class);
    }
}

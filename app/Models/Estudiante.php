<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Estudiante extends Model
{
use HasFactory;

    protected $table = 'estudiantes';
    protected $primaryKey = 'id_estudiante';
    protected $fillable = ['id_estudiante', 'codigo_alumno', 'carrera', 'ciclo_academico'];
    public $timestamps = false;

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_estudiante');
    }

    public function tesis()
    {
        return $this->hasMany(Tesis::class, 'id_estudiante');
    }
}

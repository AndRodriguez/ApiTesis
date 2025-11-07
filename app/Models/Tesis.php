<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Tesis extends Model
{
    use HasFactory;

    protected $table = 'tesis';
    protected $primaryKey = 'id_tesis';
    protected $fillable = ['titulo', 'resumen', 'estado', 'fecha_registro', 'id_estudiante', 'id_asesor'];
    public $timestamps = false;

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante');
    }

    public function asesor()
    {
        return $this->belongsTo(Docente::class, 'id_asesor');
    }
}

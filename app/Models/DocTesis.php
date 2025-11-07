<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocTesis extends Model
{
    use HasFactory;

    protected $table = 'doc_tesis';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_subida',
        'ruta_archivo',
        'id_estudiante',
        'id_docente',
        'id_tesis'
    ];
     public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante');
    }

    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente');
    }

    public function tesis()
    {
        return $this->belongsTo(Tesis::class, 'id_tesis');
    }

    public function revisiones()
    {
        return $this->hasMany(Revision::class, 'id_doc_tesis');
    }

    public function historial()
    {
        return $this->hasMany(Historial::class, 'id_doc_tesis');
    }
}

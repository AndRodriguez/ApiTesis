<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Revision extends Model
{
     use HasFactory;

    protected $table = 'revision';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'comentario',
        'estado',
        'fecha_revision',
        'id_docente',
        'id_doc_tesis'
    ];

     public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente');
    }

    public function docTesis()
    {
        return $this->belongsTo(DocTesis::class, 'id_doc_tesis');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Historial extends Model
{
    use HasFactory;

    protected $table = 'historial';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'accion',
        'fecha',
        'usuario',
        'id_doc_tesis'
    ];
    public function docTesis()
    {
        return $this->belongsTo(DocTesis::class, 'id_doc_tesis');
    }
}

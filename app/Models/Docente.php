<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Docente extends Model
{
   use HasFactory;

    protected $table = 'docentes';
    protected $primaryKey = 'id_docente';
    protected $fillable = ['id_docente', 'especialidad', 'categoria'];
    public $timestamps = false;

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_docente');
    }

    public function tesisAsesoradas()
    {
        return $this->hasMany(Tesis::class, 'id_asesor');
    }

}

<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticable;
class Usuario extends Model
{
    use HasFactory;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    protected $fillable = ['nombre', 'apellido', 'correo', 'contrasena', 'id_rol'];
    public $timestamps = false;

    protected $hidden = ['contrasena'];

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function estudiante()
    {
        return $this->hasOne(Estudiante::class, 'id_estudiante');
    }

    public function docente()
    {
        return $this->hasOne(Docente::class, 'id_docente');
    }
}

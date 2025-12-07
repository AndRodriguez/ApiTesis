<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class AuthUsuario extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = ['nombre', 'apellido', 'correo', 'contrasena', 'id_rol'];
    protected $hidden = ['contrasena'];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'correo' => $this->correo,
        ];
    }

    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}

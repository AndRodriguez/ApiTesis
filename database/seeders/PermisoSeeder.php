<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermisoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('permisos')->insertOrIgnore([
            ['id_permiso'=>1,'clave'=>'usuarios.ver','nombre'=>'Ver usuarios','descripcion'=>null],
            ['id_permiso'=>2,'clave'=>'usuarios.crear','nombre'=>'Crear usuarios','descripcion'=>null],
            ['id_permiso'=>3,'clave'=>'usuarios.editar','nombre'=>'Editar usuarios','descripcion'=>null],
            ['id_permiso'=>4,'clave'=>'usuarios.eliminar','nombre'=>'Eliminar usuarios','descripcion'=>null],
            ['id_permiso'=>5,'clave'=>'tesis.ver','nombre'=>'Ver tesis','descripcion'=>null],
            ['id_permiso'=>6,'clave'=>'tesis.crear','nombre'=>'Crear tesis','descripcion'=>null],
            ['id_permiso'=>7,'clave'=>'tesis.editar','nombre'=>'Editar tesis','descripcion'=>null],
            ['id_permiso'=>8,'clave'=>'tesis.revisar','nombre'=>'Revisar tesis','descripcion'=>null],
        ]);
    }
}
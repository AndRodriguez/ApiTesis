<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insertOrIgnore([
            ['id_rol' => 1, 'nombre_rol' => 'administrador'],
            ['id_rol' => 2, 'nombre_rol' => 'jurado'],
            ['id_rol' => 3, 'nombre_rol' => 'autor'],
            ['id_rol' => 4, 'nombre_rol' => 'asesor'],
            ['id_rol' => 5, 'nombre_rol' => 'docente'],
        ]);
    }
}

<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolPermisoSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (id_rol = 1) -> todos los permisos
        $permIds = DB::table('permisos')->pluck('id_permiso')->all();
        DB::transaction(function() use ($permIds) {
            foreach ($permIds as $pid) {
                DB::table('rol_permiso')->insertOrIgnore([
                    'id_rol' => 1,
                    'id_permiso' => $pid,
                ]);
            }
        });

        // Jurado (id_rol = 2): ver tesis, revisar tesis
        $juradoPerms = DB::table('permisos')->whereIn('clave', ['tesis.ver','tesis.revisar'])->pluck('id_permiso')->all();
        foreach ($juradoPerms as $pid) {
            DB::table('rol_permiso')->insertOrIgnore(['id_rol'=>2,'id_permiso'=>$pid]);
        }

        // Autor (id_rol = 3): ver/crear/editar su tesis
        $autorPerms = DB::table('permisos')->whereIn('clave', ['tesis.ver','tesis.crear','tesis.editar'])->pluck('id_permiso')->all();
        foreach ($autorPerms as $pid) {
            DB::table('rol_permiso')->insertOrIgnore(['id_rol'=>3,'id_permiso'=>$pid]);
        }

        // Asesor (id_rol = 4): ver tesis, revisar tesis
        foreach ($juradoPerms as $pid) {
            DB::table('rol_permiso')->insertOrIgnore(['id_rol'=>4,'id_permiso'=>$pid]);
        }

        // Docente (id_rol = 5): ver tesis
        $docentePerms = DB::table('permisos')->whereIn('clave', ['tesis.ver'])->pluck('id_permiso')->all();
        foreach ($docentePerms as $pid) {
            DB::table('rol_permiso')->insertOrIgnore(['id_rol'=>5,'id_permiso'=>$pid]);
        }
    }
}
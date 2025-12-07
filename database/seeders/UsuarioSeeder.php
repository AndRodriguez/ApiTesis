<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        //Administrador
        DB::table('usuarios')->insertGetId([
            'nombre'     => 'Administrador',
            'apellido'   => 'Sitio Web',
            'correo'     => 'admin@gmail.com',
            'contrasena' => Hash::make('admin123'),
            'id_rol'     => 1, // administrador
        ]);

        // Autor (crea también estudiante)
        $autorId = DB::table('usuarios')->insertGetId([
            'nombre'     => 'Teresa',
            'apellido'   => 'Guanilo',
            'correo'     => 'teresa.guanilo@unitru.edu',
            'contrasena' => Hash::make('usuario123'),
            'id_rol'     => 3, // autor
        ]);

        DB::table('estudiantes')->insert([
            'id_estudiante'   => $autorId,
            'codigo_alumno'   => 'A20250123',
            'carrera'         => 'Ingeniería de Sistemas',
            'ciclo_academico' => 'X',
        ]);

        // Docente (crea también docente)
        $docenteId = DB::table('usuarios')->insertGetId([
            'nombre'     => 'Juan',
            'apellido'   => 'Luna',
            'correo'     => 'juan.luna@unitru.edu',
            'contrasena' => Hash::make('usuario123'),
            'id_rol'     => 5, // docente
        ]);

        DB::table('docentes')->insert([
            'id_docente'   => $docenteId,
            'especialidad' => 'Ingeniería de Software',
            'categoria'    => 'Investigacion',
        ]);

        // Asesor (opcional)
        $asesorId = DB::table('usuarios')->insertGetId([
            'nombre'     => 'Carlos',
            'apellido'   => 'Pérez',
            'correo'     => 'carlos.perez@unitru.edu',
            'contrasena' => Hash::make('usuario123'),
            'id_rol'     => 4, // asesor
        ]);

        DB::table('docentes')->insert([
            'id_docente'   => $asesorId,
            'especialidad' => 'Gestión de Proyectos',
            'categoria'    => 'Investigacion',
        ]);
    }
}
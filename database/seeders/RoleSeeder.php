<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'nombre' => 'candidato',
            'descripcion' => 'Usuario que busca empleo',
        ]);

        Role::create([
            'nombre' => 'empresa',
            'descripcion' => 'Empresa que publica ofertas',
        ]);

        Role::create([
            'nombre' => 'admin',
            'descripcion' => 'Administrador del sistema',
        ]);
    }
}

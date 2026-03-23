<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Alumno
        User::updateOrCreate(
            ['email' => 'alumno@uaemex.mx'],
            [
                'name' => 'Alumno de Prueba',
                'password' => Hash::make('password123'),
                'sector' => 'Alumnado'
            ]
        );

        // Académico
        User::updateOrCreate(
            ['email' => 'academico@uaemex.mx'],
            [
                'name' => 'Académico de Prueba',
                'password' => Hash::make('password123'),
                'sector' => 'Académico'
            ]
        );

        // Administrativo
        User::updateOrCreate(
            ['email' => 'administrativo@uaemex.mx'],
            [
                'name' => 'Administrativo de Prueba',
                'password' => Hash::make('password123'),
                'sector' => 'Administrativo'
            ]
        );
    }
}

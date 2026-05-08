<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\Mentor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        // ── Alumno demo ──────────────────────────────────────
        $alumno = User::firstOrCreate(
            ['email' => 'juan@demo.com'],
            [
                'name'     => 'Juan Pérez',
                'password' => Hash::make('Demo1234'),
                'role'     => 'alumno',
            ]
        );

        Alumno::firstOrCreate(
            ['user_id' => $alumno->id],
            [
                'carrera'     => 'Ingeniería en Sistemas',
                'semestre'    => 6,
                'universidad' => 'Universidad Autónoma',
                'biography'   => 'Apasionado por el desarrollo web y las nuevas tecnologías.',
            ]
        );

        // ── Mentor demo ──────────────────────────────────────
        $mentor = User::firstOrCreate(
            ['email' => 'tech@demo.com'],
            [
                'name'     => 'Tech Mentor',
                'password' => Hash::make('Demo1234'),
                'role'     => 'mentor',
            ]
        );

        Mentor::firstOrCreate(
            ['user_id' => $mentor->id],
            [
                'cedula_profesional' => '12345678',
                'linkedin_url'       => 'https://linkedin.com/in/tech-mentor',
                'especialidad'       => 'Backend',
            ]
        );

        $this->command->info('✅ Cuentas demo creadas:');
        $this->command->info('   Alumno  → juan@demo.com  | Demo1234');
        $this->command->info('   Mentor  → tech@demo.com  | Demo1234');
    }
}

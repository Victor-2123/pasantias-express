<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reto;
use App\Models\Empresa;
use App\Models\Carrera;

class RetosSeeder extends Seeder
{
    public function run()
    {
        // Ensure empresas exist
        $e1 = Empresa::firstOrCreate(['nombre' => 'Microsoft / Windows']);
        $e2 = Empresa::firstOrCreate(['nombre' => 'Cisco']);
        $e3 = Empresa::firstOrCreate(['nombre' => 'MN Home Center']);
        $e4 = Empresa::firstOrCreate(['nombre' => 'Sinergia Software Factory']);
        $e5 = Empresa::firstOrCreate(['nombre' => 'BioSalud Digital']);
        $e6 = Empresa::firstOrCreate(['nombre' => 'FADU Studio Center']);

        // Ensure base carreras exist
        $cSistemas = Carrera::firstOrCreate(['nombre' => 'Ing. en Sistemas Computacionales']);
        $cSoftware = Carrera::firstOrCreate(['nombre' => 'Ing. en Software']);

        // All 30 retos that match the frontend JS array exactly
        $retos = [
            ['titulo' => 'Optimizar una base de datos MySQL',    'carrera' => 'Sistemas',          'dif' => 'Media',    'cat' => 'Ingeniería'],
            ['titulo' => 'Diseñar la UI de un sistema POS',      'carrera' => 'Software',          'dif' => 'Media',    'cat' => 'Ingeniería'],
            ['titulo' => 'Simular un triaje de urgencias',       'carrera' => 'Medicina',          'dif' => 'Avanzada', 'cat' => 'Salud'],
            ['titulo' => 'Plan de marketing para PyME local',    'carrera' => 'Negocios',          'dif' => 'Fácil',    'cat' => 'Negocios'],
            ['titulo' => 'Modelado 3D de parque sustentable',    'carrera' => 'Arquitectura',      'dif' => 'Avanzada', 'cat' => 'Artes/Educación'],
            ['titulo' => 'Auditoría de red LAN universitaria',   'carrera' => 'TI',                'dif' => 'Media',    'cat' => 'Ingeniería'],
            ['titulo' => 'Campaña de identidad visual',          'carrera' => 'Diseño',            'dif' => 'Fácil',    'cat' => 'Artes/Educación'],
            ['titulo' => 'Configuración de servidor Azure',      'carrera' => 'Sistemas',          'dif' => 'Media',    'cat' => 'Ingeniería'],
            ['titulo' => 'Redacción de contrato laboral',        'carrera' => 'Derecho',           'dif' => 'Media',    'cat' => 'Negocios'],
            ['titulo' => 'Análisis de suelo para cimentación',   'carrera' => 'Civil',             'dif' => 'Avanzada', 'cat' => 'Ingeniería'],
            ['titulo' => 'Crear API REST con Laravel',           'carrera' => 'Software',          'dif' => 'Media',    'cat' => 'Ingeniería'],
            ['titulo' => 'Campaña en Google Ads',                'carrera' => 'Estrategia',        'dif' => 'Fácil',    'cat' => 'Negocios'],
            ['titulo' => 'Elaborar balance general',             'carrera' => 'Contaduría',        'dif' => 'Media',    'cat' => 'Negocios'],
            ['titulo' => 'Plan nutricional para deportistas',    'carrera' => 'Nutrición',         'dif' => 'Media',    'cat' => 'Salud'],
            ['titulo' => 'Animación 3D para comercial',          'carrera' => 'Animación',         'dif' => 'Avanzada', 'cat' => 'Ingeniería'],
            ['titulo' => 'Diagnóstico de paciente virtual',      'carrera' => 'Médico Cirujano',   'dif' => 'Avanzada', 'cat' => 'Salud'],
            ['titulo' => 'Análisis financiero para startups',    'carrera' => 'Admin',             'dif' => 'Media',    'cat' => 'Negocios'],
            ['titulo' => 'Desarrollo de App móvil híbrida',      'carrera' => 'Software',          'dif' => 'Avanzada', 'cat' => 'Ingeniería'],
            ['titulo' => 'Estrategia de RRSS',                   'carrera' => 'Comunicación',      'dif' => 'Fácil',    'cat' => 'Artes/Educación'],
            ['titulo' => 'Menú vegano para restaurante',         'carrera' => 'Gastronomía',       'dif' => 'Media',    'cat' => 'Artes/Educación'],
            ['titulo' => 'Manejo de crisis en redes',            'carrera' => 'Psicología',        'dif' => 'Media',    'cat' => 'Salud'],
            ['titulo' => 'Análisis criminológico de caso',       'carrera' => 'Criminología',      'dif' => 'Avanzada', 'cat' => 'Negocios'],
            ['titulo' => 'Composición musical para corto',       'carrera' => 'Música',            'dif' => 'Avanzada', 'cat' => 'Artes/Educación'],
            ['titulo' => 'Ruta turística de Tampico',            'carrera' => 'Turismo',           'dif' => 'Fácil',    'cat' => 'Negocios'],
            ['titulo' => 'Cuidados post-operatorios',            'carrera' => 'Enfermería',        'dif' => 'Media',    'cat' => 'Salud'],
            ['titulo' => 'Diseño de logotipo',                   'carrera' => 'Diseño Gráfico',    'dif' => 'Fácil',    'cat' => 'Artes/Educación'],
            ['titulo' => 'Implementación de VLANs',              'carrera' => 'TI',                'dif' => 'Media',    'cat' => 'Ingeniería'],
            ['titulo' => 'Formulación de cosméticos',            'carrera' => 'QFB',               'dif' => 'Avanzada', 'cat' => 'Salud'],
            ['titulo' => 'Plano estructural de vivienda',        'carrera' => 'Arquitectura',      'dif' => 'Avanzada', 'cat' => 'Artes/Educación'],
            ['titulo' => 'Simulador de comercio exterior',       'carrera' => 'Negocios Digitales','dif' => 'Media',    'cat' => 'Ingeniería'],
        ];

        foreach ($retos as $retoData) {
            Reto::firstOrCreate(
                ['titulo' => $retoData['titulo']],
                [
                    'carrera' => $retoData['carrera'],
                    'dif'     => $retoData['dif'],
                    'cat'     => $retoData['cat'],
                ]
            );
        }

        $this->command->info('✅ 30 retos seeded/synced successfully.');
    }
}

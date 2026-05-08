<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Question;
use App\Models\TestResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VocationalTestController extends Controller
{
    private array $recommendations = [
        'Ingeniería' => [
            ['carrera' => 'Ing. en Sistemas Computacionales', 'uni' => 'UAT FIT / ITCM'],
            ['carrera' => 'Ing. en Software',                 'uni' => 'Tecmilenio Tampico'],
            ['carrera' => 'Ing. en TI',                      'uni' => 'UT Altamira'],
        ],
        'Salud' => [
            ['carrera' => 'Médico Cirujano', 'uni' => 'UAT Tampico / UNE'],
            ['carrera' => 'Psicología',      'uni' => 'IEST / UVM Tampico'],
            ['carrera' => 'Nutrición',       'uni' => 'UNE / UVM Tampico'],
        ],
        'Negocios' => [
            ['carrera' => 'Administración de Empresas', 'uni' => 'UAT / ITESM Tampico'],
            ['carrera' => 'Contaduría Pública',         'uni' => 'UAT / UNID'],
            ['carrera' => 'Estrategia y Negocios',      'uni' => 'ITESM Tampico'],
        ],
        'Artes/Educación' => [
            ['carrera' => 'Diseño Gráfico', 'uni' => 'UAT / IEST / Tecmilenio'],
            ['carrera' => 'Arquitectura',   'uni' => 'UAT FADU / IEST'],
            ['carrera' => 'Comunicación',   'uni' => 'UAT / UNE'],
        ],
    ];

    /**
     * GET /test-vocacional
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAlumno()) {
            return redirect()->route('auth');
        }

        // Si ya completó el test, mostrar resultado directamente
        $result = TestResult::where('user_id', $user->id)->latest()->first();
        $hasPreviousResult = TestResult::where('user_id', $user->id)->where('completed', true)->exists();

        // Nuevo test: seleccionar 30 preguntas aleatorias del banco de 100
        $selected = Question::inRandomOrder()->limit(30)->get();

        if ($result && $result->completed) {
            return view('test.show', [
                'user'      => $user,
                'questions' => $selected,
                'answers'   => [],
                'resultId'  => $result->id,
                'preloaded' => [
                    'winner' => $result->category_winner,
                    'scores' => $result->score_breakdown,
                    'reco'   => $this->getRecommendation($result->category_winner),
                ],
                'hasPreviousResult' => $hasPreviousResult,
            ]);
        }

        // Test en progreso: retomarlo
        if ($result && !$result->completed) {
            $questions = Question::whereIn('id', $result->selected_question_ids)->get()->keyBy('id');
            $orderedQuestions = collect($result->selected_question_ids)->map(fn($id) => $questions[$id]);
            return view('test.show', [
                'user'      => $user,
                'questions' => $orderedQuestions,
                'answers'   => $result->answers ?? [],
                'resultId'  => $result->id,
                'preloaded' => null,
                'hasPreviousResult' => $hasPreviousResult,
            ]);
        }

        // if not completed, generate 30 new ones if not found (shouldn't happen)
        $selected = Question::inRandomOrder()->limit(30)->get();

        $result = TestResult::create([
            'user_id'               => $user->id,
            'category_winner'       => '',
            'score_breakdown'       => ['Ingeniería' => 0, 'Salud' => 0, 'Negocios' => 0, 'Artes/Educación' => 0],
            'selected_question_ids' => $selected->pluck('id')->toArray(),
            'answers'               => [],
            'completed'             => false,
        ]);

        return view('test.show', [
            'user'      => $user,
            'questions' => $selected,
            'answers'   => [],
            'resultId'  => $result->id,
            'preloaded' => null,
            'hasPreviousResult' => $hasPreviousResult,
        ]);
    }

    /**
     * POST /test-vocacional/submit  (AJAX)
     */
    public function submit(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $request->validate([
            'result_id' => 'required|integer',
            'answers'   => 'required|array',
            'completed' => 'required|boolean',
        ]);

        $result = TestResult::where('id', $request->result_id)
                            ->where('user_id', $user->id)
                            ->firstOrFail();

        $result->answers = $request->answers;

        if ($request->completed) {
            $scores    = ['Ingeniería' => 0, 'Salud' => 0, 'Negocios' => 0, 'Artes/Educación' => 0];
            $questions = Question::whereIn('id', array_keys($request->answers))->get()->keyBy('id');

            foreach ($request->answers as $qId => $selectedCategory) {
                if (isset($scores[$selectedCategory])) {
                    $scores[$selectedCategory]++;
                }
            }

            $maxScore = max($scores);
            $winners  = array_keys(array_filter($scores, fn($s) => $s === $maxScore));
            $winner   = $winners[array_rand($winners)];

            $result->score_breakdown = $scores;
            $result->category_winner = $winner;
            $result->completed       = true;

            Alumno::where('user_id', $user->id)
                  ->update(['test_completed' => true, 'vocational_area' => $winner]);
        }

        $result->save();

        return response()->json([
            'success'   => true,
            'completed' => $request->completed,
            'winner'    => $result->category_winner ?? null,
            'scores'    => $result->score_breakdown ?? null,
            'reco'      => $request->completed ? $this->getRecommendation($result->category_winner) : null,
        ]);
    }



    private function getRecommendation(string $area): array
    {
        $recos = $this->recommendations[$area] ?? [];
        return $recos[array_rand($recos)] ?? ['carrera' => $area, 'uni' => 'UAT'];
    }

    /**
     * GET /test-vocacional/history (AJAX)
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        $history = TestResult::where('user_id', $user->id)
            ->where('completed', true)
            ->oldest() // Orden cronológico (del primer test al más reciente)
            ->get(); // Traer todos para el timeline o los últimos 5

        // Si son muchos, limitamos a los últimos 5 y los ordenamos ascendente
        if ($history->count() > 5) {
            $history = $history->slice(-5)->values();
        }

        $formatted = $history->map(function ($item) {
            return [
                'id' => $item->id,
                'date' => $item->created_at->translatedFormat('j F'), // Ej: 15 Mayo
                'profile' => $item->category_winner,
                'scores' => $item->score_breakdown
            ];
        });

        return response()->json([
            'success' => true,
            'history' => $formatted
        ]);
    }

    public function downloadReport(Request $request)
    {
        $user = Auth::user();
        $latestTest = TestResult::where('user_id', $user->id)
            ->where('completed', true)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$latestTest) {
            return redirect()->back()->with('error', 'No hay historial para generar reporte.');
        }

        $scores = $latestTest->score_breakdown;
        $winner = $latestTest->category_winner;

        // Empresas recomendadas según perfil
        $todasLasEmpresas = [
            'Ingeniería' => [
                ['nombre' => 'Microsoft / Windows', 'desc' => 'Desarrollo en Azure y tecnologías .NET en zona norte.'],
                ['nombre' => 'PetroGolfo Engineering', 'desc' => 'Ingeniería estructural y simulación FEM.'],
                ['nombre' => 'AquaMar Construction', 'desc' => 'Infraestructura marítima y portuaria en Altamira.']
            ],
            'Salud' => [
                ['nombre' => 'BioSalud Digital', 'desc' => 'Startup de telemedicina y expedientes clínicos electrónicos.'],
                ['nombre' => 'Hospital Ángeles Tampico', 'desc' => 'Prácticas clínicas y cuidado preventivo de primer nivel.']
            ],
            'Negocios' => [
                ['nombre' => 'Nexus Logistics & Port', 'desc' => 'Logística inteligente y comercio exterior en Altamira.'],
                ['nombre' => 'Deloitte', 'desc' => 'Consultoría financiera, fiscal y estratégica corporativa.']
            ],
            'Artes/Educación' => [
                ['nombre' => 'FADU Studio Center', 'desc' => 'Diseño arquitectónico sustentable y renderizado 3D.'],
                ['nombre' => 'Apple / Mac Education', 'desc' => 'Innovación en creación de contenido y pedagogía digital.']
            ]
        ];

        $empresas = $todasLasEmpresas[$winner] ?? [];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('test.pdf', [
            'user' => $user,
            'scores' => $scores,
            'winner' => $winner,
            'empresas' => $empresas
        ]);

        $fileName = 'Reporte_Vocacional_' . str_replace(' ', '_', $user->name) . '_' . now()->format('Ymd') . '.pdf';

        return $pdf->download($fileName);
    }
}

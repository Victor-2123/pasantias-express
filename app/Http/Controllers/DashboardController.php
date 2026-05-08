<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\AlumnoReto;
use App\Models\Reto;
use App\Models\Submission;
use App\Models\Notificacion;
use App\Models\Empresa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function alumno()
    {
        $user = Auth::user();

        if (!$user || !$user->isAlumno()) {
            return redirect('/auth');
        }

        // Marcar retos expirados antes de cargar la vista
        $this->expireOverdueRetos($user->id);

        $alumno       = $user->alumno;
        $testCompleted = $alumno?->test_completed ?? false;
        $vocationalArea = $alumno?->vocational_area ?? null;

        $retos = Reto::where('status', 'publicado')->get()->map(function($r) {
            $difMap = ['12h' => 'Fácil', '24h' => 'Media', '48h' => 'Difícil', '72h' => 'Avanzada'];
            $r->dif = $difMap[$r->dif] ?? $r->dif;
            
            $mainCategories = ['Ingeniería', 'Salud', 'Negocios', 'Artes/Educación'];
            
            if (!in_array($r->cat, $mainCategories)) {
                $carrera = strtolower($r->carrera ?? '');
                $titulo = strtolower($r->titulo ?? '');

                if (str_contains($carrera, 'arquitectura') || str_contains($carrera, 'diseño') || str_contains($carrera, 'arte') || str_contains($carrera, 'comunicación') || str_contains($carrera, 'gastronomía') || str_contains($carrera, 'educación')) {
                    $r->cat = 'Artes/Educación';
                } elseif (str_contains($carrera, 'medicina') || str_contains($carrera, 'enfermería') || str_contains($carrera, 'nutrición') || str_contains($carrera, 'psicología') || str_contains($carrera, 'químico')) {
                    $r->cat = 'Salud';
                } elseif (str_contains($carrera, 'negocios') || str_contains($carrera, 'admin') || str_contains($carrera, 'contaduría') || str_contains($carrera, 'finanzas') || str_contains($carrera, 'marketing') || str_contains($carrera, 'turismo') || str_contains($carrera, 'derecho')) {
                    $r->cat = 'Negocios';
                } else {
                    // Si es Ing, Sistemas, o no tiene carrera (ej. MySQL, PHP, AWS, Dashboard)
                    $r->cat = 'Ingeniería';
                }
            }
            
            return $r;
        });

        $retosGrouped = $retos->groupBy('cat')->sortBy(function($group, $key) use ($vocationalArea) {
            if ($key === $vocationalArea) {
                return "0"; // Top priority
            }
            return "1_" . $key; // Alphabetical
        })->map(function($group, $key) {
            return [
                'category' => $key,
                'retos' => $group->values()->toArray()
            ];
        })->values()->toArray();
        $totalRetos = $retos->count();
        $retosRevisados = Submission::where('user_id', $user->id)
                            ->where('score', '>=', 70)
                            ->count();
        $notificaciones = Notificacion::whereDoesntHave('users', function($q) use ($user) {
            $q->where('user_id', $user->id)->where('notificacion_user.is_deleted', true);
        })->latest()->take(5)->get();
        $retosEnviados = Submission::where('user_id', $user->id)->count();
        $retosCompletadosTitulos = Submission::where('user_id', $user->id)->pluck('challenge_title')->toArray();

        $hasCompletedTest = \App\Models\TestResult::where('user_id', $user->id)->exists();

        return view('dashboard.alumno', compact('user', 'alumno', 'testCompleted', 'hasCompletedTest', 'vocationalArea', 'totalRetos', 'retosRevisados', 'retosEnviados', 'notificaciones', 'retosCompletadosTitulos', 'retos', 'retosGrouped'));
    }

    public function mentor()
    {
        $user = Auth::user();

        if (!$user || !$user->isMentor()) {
            return redirect('/auth');
        }

        $mentor = $user->mentor;

        // Fetch all submissions with user details
        $submissions = \App\Models\Submission::with(['user.alumno', 'messages' => function($q) {
            $q->latest();
        }])->orderBy('created_at', 'desc')->get();
        
        // Enhance submissions with "badge" and time info
        $submissions->transform(function ($sub) {
            $reto = \App\Models\Reto::where('titulo', $sub->challenge_title)->first();
            $sub->badge_color = 'yellow'; // default: enviado recientemente
            $sub->badge_text = 'Nuevo';
            
            if ($sub->status === 'revisado' || $sub->status === 'calificado') {
                $sub->badge_color = 'green';
                $sub->badge_text = 'Calificado';
            } else {
                if ($reto) {
                    $alumnoReto = \App\Models\AlumnoReto::where('user_id', $sub->user_id)
                        ->where('reto_id', $reto->id)
                        ->first();
                    
                    if ($alumnoReto && now()->addHours(5)->greaterThanOrEqualTo($alumnoReto->expires_at ?? now()->addDays(10))) {
                        $sub->badge_color = 'red';
                        $sub->badge_text = 'Urgente';
                    }
                }
            }

            // Si el último mensaje es del alumno y el status no es revisado/calificado (o si queremos que siempre se muestre)
            // Se prioriza mostrar "Mensaje Nuevo" si hay comunicación sin responder del mentor
            $latestMessage = $sub->messages->first();
            if ($latestMessage && $latestMessage->user_id === $sub->user_id) {
                $sub->badge_color = 'blue';
                $sub->badge_text = 'Mensaje Nuevo';
            }

            return $sub;
        });

        $notificaciones = \App\Models\Notificacion::whereDoesntHave('users', function($q) use ($user) {
            $q->where('user_id', $user->id)->where('notificacion_user.is_deleted', true);
        })->latest()->take(5)->get();

        $carreras = \App\Models\Carrera::orderBy('nombre')->get();
        $borradores = \App\Models\Reto::where('mentor_id', $user->id)
            ->where('status', 'borrador')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.mentor', compact('user', 'mentor', 'submissions', 'notificaciones', 'carreras', 'borradores'));
    }

    public function updateProfile(\Illuminate\Http\Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'No autenticado'], 401);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'skills' => 'nullable|array',
            'profile_photo' => 'nullable|image|max:2048',
            'especialidad' => 'nullable|string|max:255',
            'empresa' => 'nullable|string|max:255',
            'linkedin_url' => 'nullable|url|max:255',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->skills = $request->skills ?? [];

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profiles', 'public');
            $user->profile_photo_url = '/storage/' . $path;
        }

        $user->save();

        if ($user->isMentor() && $user->mentor) {
            $user->mentor->update([
                'especialidad' => $request->especialidad,
                'empresa' => $request->empresa,
                'linkedin_url' => $request->linkedin_url,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => '¡Perfil actualizado con éxito!',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'profile_photo_url' => $user->profile_photo_url,
                'skills' => $user->skills,
            ]
        ]);
    }
    public function recordCareerView(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAlumno()) {
            return response()->json(['success' => false], 401);
        }

        $request->validate([
            'carrera_nombre' => 'required|string|max:255',
            'carrera_unis'   => 'nullable|string|max:500',
            'carrera_area'   => 'nullable|string|max:100',
            'type'           => 'nullable|string|in:carrera,empresa,reto',
        ]);

        $alumno = $user->alumno;
        if (!$alumno) {
            return response()->json(['success' => false, 'message' => 'Alumno no encontrado'], 404);
        }

        $activities = $alumno->recent_activities ?? [];

        // Build the new activity entry
        $newEntry = [
            'type'    => $request->type ?? 'carrera',
            'nombre'  => $request->carrera_nombre,
            'unis'    => $request->carrera_unis ?? '',
            'area'    => $request->carrera_area ?? '',
            'viewed_at' => now()->toIso8601String(),
        ];

        // Remove any existing entry for this career (avoid duplicates)
        $activities = array_values(array_filter($activities, function ($a) use ($request) {
            return $a['nombre'] !== $request->carrera_nombre;
        }));

        // Prepend the new entry
        array_unshift($activities, $newEntry);

        // Keep only the 3 most recent
        $activities = array_slice($activities, 0, 3);

        $alumno->recent_activities = $activities;
        $alumno->save();

        return response()->json(['success' => true, 'activities' => $activities]);
    }

    public function getRecentActivities()
    {
        $user = Auth::user();
        if (!$user || !$user->isAlumno()) {
            return response()->json([]);
        }

        $alumno = $user->alumno;
        $activities = $alumno?->recent_activities ?? [];

        return response()->json($activities);
    }

    public function getCounts()
    {
        $user = Auth::user();
        if (!$user) return response()->json([]);

        // Expirar retos pendientes antes de devolver datos
        $this->expireOverdueRetos($user->id);

        $totalRetos = Reto::where('status', 'publicado')->count();
        $retosRevisados = Submission::where('user_id', $user->id)
                            ->where('score', '>=', 70)
                            ->count();
        $notificaciones = Notificacion::whereDoesntHave('users', function($q) use ($user) {
            $q->where('user_id', $user->id)->where('notificacion_user.is_deleted', true);
        })->latest()->take(5)->get();
        $empresasMaestria = Empresa::all()->mapWithKeys(fn($e) => [$e->nombre => $e->getMaestriaPara($user->id)])->toArray();
        
        $retosActivos = AlumnoReto::where('user_id', $user->id)
            ->join('retos', 'alumno_reto.reto_id', '=', 'retos.id')
            ->select('alumno_reto.*', 'retos.titulo', 'retos.dif')
            ->get()->toArray();

        $retosEnviados = Submission::where('user_id', $user->id)->count();
        // Obj 17: Actualiza el contador del inicio del alumno solo si la calificación final es >= 70/100
        $retosCompletadosTitulos = Submission::where('user_id', $user->id)
            ->where('score', '>=', 70)
            ->pluck('challenge_title')
            ->toArray();

        // Contadores para el dashboard
        $retosEnProgresoCount = AlumnoReto::where('user_id', $user->id)
            ->where('status', AlumnoReto::STATUS_PROGRESO)
            ->count();

        return response()->json([
            'totalRetos'             => $totalRetos,
            'retosRevisados'         => $retosRevisados,
            'retosEnviados'          => $retosEnviados,
            'notificaciones'         => $notificaciones,
            'empresasMaestria'       => $empresasMaestria,
            'retosActivos'           => $retosActivos,
            'retosCompletadosTitulos' => $retosCompletadosTitulos,
            'retosEnProgresoCount'   => $retosEnProgresoCount,
        ]);
    }

    /**
     * ══════════════════════════════════════════════════════════════
     * INICIAR RETO — Lógica central del botón "Inicio"
     * ══════════════════════════════════════════════════════════════
     *
     * Pre-condiciones:
     *   1. Alumno autenticado
     *   2. Reto existe en DB
     *   3. Máximo 3 retos en progreso
     *   4. No estar bloqueado
     *   5. No haber entregado ya
     *
     * Al iniciar:
     *   - Status → 'progreso'
     *   - Registra started_at y expires_at (según dificultad)
     *   - Limpia blocked_until
     */
    public function startReto(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAlumno()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 401);
        }

        $request->validate([
            'challenge_title' => 'required|string|max:255',
        ]);

        $reto = Reto::where('titulo', $request->challenge_title)->first();
        if (!$reto) {
            return response()->json(['success' => false, 'message' => 'Reto no encontrado en DB'], 404);
        }

        $existing = AlumnoReto::where('user_id', $user->id)
            ->where('reto_id', $reto->id)
            ->first();

        // ── Verificar bloqueo activo ──
        if ($existing && $existing->isActivelyBlocked()) {
            $remaining = now()->diffForHumans($existing->blocked_until, ['parts' => 2]);
            return response()->json([
                'success' => false,
                'blocked' => true,
                'blocked_until' => $existing->blocked_until->toIso8601String(),
                'message' => "Reto bloqueado por incumplimiento. Inténtalo de nuevo en {$remaining}."
            ]);
        }

        // ── Verificar si ya fue entregado ──
        if ($existing && $existing->status === AlumnoReto::STATUS_ENTREGADO) {
            return response()->json([
                'success' => false,
                'message' => 'El reto ya fue entregado.'
            ]);
        }

        // ── Verificar si ya está en progreso ──
        if ($existing && $existing->status === AlumnoReto::STATUS_PROGRESO) {
            return response()->json([
                'success' => false,
                'message' => 'Este reto ya está en progreso.'
            ]);
        }

        // ── Pre-condición: Límite de 3 retos activos ──
        $activeCount = AlumnoReto::where('user_id', $user->id)
            ->where('status', AlumnoReto::STATUS_PROGRESO)
            ->count();

        if ($activeCount >= AlumnoReto::MAX_ACTIVE) {
            return response()->json([
                'success'    => false,
                'limit'      => true,
                'message'    => 'Solo puedes tener 3 retos activos. Termina uno para iniciar otro.',
                'activeCount' => $activeCount,
            ]);
        }

        // ── Calcular duración según dificultad ──
        $hours = AlumnoReto::getHoursForDifficulty($reto->dif ?? 'fácil');
        $now   = Carbon::now();

        if ($existing) {
            // Re-iniciar reto (después de bloqueo expirado o estado fallado sin bloqueo)
            $existing->update([
                'status'        => AlumnoReto::STATUS_PROGRESO,
                'started_at'    => $now,
                'expires_at'    => $now->copy()->addHours($hours),
                'blocked_until' => null,
            ]);
        } else {
            AlumnoReto::create([
                'user_id'    => $user->id,
                'reto_id'    => $reto->id,
                'started_at' => $now,
                'expires_at' => $now->copy()->addHours($hours),
                'status'     => AlumnoReto::STATUS_PROGRESO,
            ]);
        }

        $activeCount = AlumnoReto::where('user_id', $user->id)
            ->where('status', AlumnoReto::STATUS_PROGRESO)
            ->count();

        return response()->json([
            'success'      => true,
            'message'      => '¡Reto iniciado! El reloj ha comenzado.',
            'hours'        => $hours,
            'started_at'   => $now->toIso8601String(),
            'expires_at'   => $now->copy()->addHours($hours)->toIso8601String(),
            'activeCount'  => $activeCount,
        ]);
    }

    public function cancelReto(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAlumno()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 401);
        }

        $request->validate([
            'challenge_title' => 'required|string|max:255',
        ]);

        $reto = Reto::where('titulo', $request->challenge_title)->first();
        if (!$reto) {
            return response()->json(['success' => false, 'message' => 'Reto no encontrado en DB'], 404);
        }

        $alumnoReto = AlumnoReto::where('user_id', $user->id)
            ->where('reto_id', $reto->id)
            ->first();

        if (!$alumnoReto) {
            return response()->json(['success' => false, 'message' => 'El reto no ha sido iniciado.'], 404);
        }

        if ($alumnoReto->status !== AlumnoReto::STATUS_PROGRESO) {
            return response()->json(['success' => false, 'message' => 'Solo se pueden cancelar retos en progreso.'], 400);
        }

        // ── Limpieza de Archivos (Obj 2) ──
        // Si el usuario había subido un archivo (submission), lo eliminamos
        $submission = \App\Models\Submission::where('user_id', $user->id)
            ->where('challenge_title', $request->challenge_title)
            ->first();

        if ($submission) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($submission->file_path);
            $submission->delete();
        }

        // ── Reversa de Estado ──
        $alumnoReto->update([
            'status'     => AlumnoReto::STATUS_PENDIENTE,
            'started_at' => null,
            'expires_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reto cancelado exitosamente.',
        ]);
    }

    /**
     * Marca retos expirados como fallados y aplica bloqueo de 72h.
     * Se invoca en getCounts() y al cargar el dashboard.
     */
    private function expireOverdueRetos(int $userId): void
    {
        $overdueRetos = AlumnoReto::where('user_id', $userId)
            ->where('status', AlumnoReto::STATUS_PROGRESO)
            ->where('expires_at', '<', now())
            ->get();

        foreach ($overdueRetos as $ar) {
            $ar->checkAndApplyExpiry();
        }
    }

    public function dismissNotificacion(Request $request)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success' => false], 401);

        $id = $request->id;

        if ($id) {
            $user->notificaciones()->syncWithoutDetaching([
                $id => ['is_deleted' => true, 'read_at' => now()]
            ]);
        } else {
            // Dismiss all currently active notifications
            $notificaciones = Notificacion::whereDoesntHave('users', function($q) use ($user) {
                $q->where('user_id', $user->id)->where('notificacion_user.is_deleted', true);
            })->pluck('id');
            
            $syncData = [];
            foreach($notificaciones as $nId) {
                $syncData[$nId] = ['is_deleted' => true, 'read_at' => now()];
            }
            $user->notificaciones()->syncWithoutDetaching($syncData);
        }

        return response()->json(['success' => true]);
    }
}

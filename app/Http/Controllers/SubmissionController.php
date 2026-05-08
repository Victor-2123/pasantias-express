<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\SubmissionMessage;
use App\Models\AlumnoReto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * Submit a challenge (file upload).
     * Incluye validación de tiempo en servidor antes de aceptar el archivo.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAlumno()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 401);
        }

        $request->validate([
            'challenge_title'      => 'required|string|max:255',
            'challenge_area'       => 'nullable|string|max:100',
            'challenge_difficulty' => 'nullable|string|max:50',
            'file'                 => 'required|file|mimes:pdf,xlsx,docx|max:10240', // 10MB max
        ]);

        // ── Validación de tiempo en servidor (Obj 5) ──
        $reto = \App\Models\Reto::where('titulo', $request->challenge_title)->first();
        if (!$reto) {
            return response()->json(['success' => false, 'message' => 'Reto no encontrado.'], 404);
        }

        $alumnoReto = AlumnoReto::where('user_id', $user->id)
            ->where('reto_id', $reto->id)
            ->first();

        if (!$alumnoReto) {
            return response()->json(['success' => false, 'message' => 'Debes iniciar este reto antes de enviar un entregable.'], 403);
        }

        // Verificar bloqueo activo
        if ($alumnoReto->isActivelyBlocked()) {
            return response()->json(['success' => false, 'message' => 'Este reto está bloqueado por incumplimiento.'], 403);
        }

        // Verificar si está fallado con bloqueo expirado
        if ($alumnoReto->status === AlumnoReto::STATUS_FALLADO && $alumnoReto->isBlockExpired()) {
            return response()->json(['success' => false, 'message' => 'Debes iniciar el reto nuevamente antes de enviar.'], 403);
        }

        // Verificar si expiró estando en progreso
        if ($alumnoReto->status === AlumnoReto::STATUS_PROGRESO && $alumnoReto->expires_at && now()->greaterThan($alumnoReto->expires_at)) {
            $alumnoReto->checkAndApplyExpiry();
            return response()->json([
                'success' => false,
                'message' => 'El tiempo para este reto ha expirado. Ha sido bloqueado por 72 horas.'
            ], 403);
        }

        // Permitir upload si está en progreso o si ya fue entregado (para re-entrega)
        if ($alumnoReto->status !== AlumnoReto::STATUS_PROGRESO && $alumnoReto->status !== AlumnoReto::STATUS_ENTREGADO) {
            return response()->json(['success' => false, 'message' => 'Estado inválido para enviar archivos.'], 403);
        }

        // Store file
        $file = $request->file('file');
        $path = $file->store('submissions/' . $user->id, 'public');

        // Check if this challenge was already submitted
        $existing = Submission::where('user_id', $user->id)
            ->where('challenge_title', $request->challenge_title)
            ->first();

        if ($existing) {
            // Check if already approved
            if ($existing->score !== null && $existing->score >= 70) {
                return response()->json(['success' => false, 'message' => 'Este reto ya fue aprobado, no puedes subir más archivos.'], 403);
            }
            
            // Update the existing submission (re-submit)
            Storage::disk('public')->delete($existing->file_path);
            $existing->update([
                'file_path'      => $path,
                'file_name'      => $file->getClientOriginalName(),
                'status'         => 'enviado',
                'score'          => null,
                'feedback'       => null,
                'reviewed_by'    => null,
                'reviewed_at'    => null,
                'attempt_number' => $existing->attempt_number + 1,
            ]);
            $submission = $existing;
        } else {
            $submission = Submission::create([
                'user_id'              => $user->id,
                'challenge_title'      => $request->challenge_title,
                'challenge_area'       => $request->challenge_area,
                'challenge_difficulty' => $request->challenge_difficulty,
                'file_path'            => $path,
                'file_name'            => $file->getClientOriginalName(),
                'status'               => 'enviado',
                'attempt_number'       => 1,
            ]);
        }

        // Calculate remaining minutes to pause the timer
        $remainingMinutes = now()->diffInMinutes($alumnoReto->expires_at, false);
        $remainingMinutes = max(0, $remainingMinutes);

        // Actualizar el estado en alumno_reto a 'entregado' para liberar el cupo
        // Se guarda el tiempo restante por si requiere mejora
        $alumnoReto->update([
            'status'            => AlumnoReto::STATUS_ENTREGADO,
            'remaining_minutes' => $remainingMinutes,
        ]);

        // Notificar a todos los mentores (badge naranja)
        $notif = \App\Models\Notificacion::create([
            'tipo' => 'Reto',
            'mensaje' => "Nuevo reto de {$user->name} esperando revisión.",
            'color' => 'naranja',
        ]);
        $mentoresIds = \App\Models\User::where('role', 'mentor')->pluck('id');
        $notif->users()->attach($mentoresIds);

        // Get total completed count for this user
        $completedCount = Submission::where('user_id', $user->id)
            ->where('score', '>=', 70)
            ->count();

        return response()->json([
            'success'         => true,
            'message'         => '¡Reto enviado con éxito!',
            'submission_id'   => $submission->id,
            'completed_count' => $completedCount,
        ]);
    }

    /**
     * Get submission status for a specific challenge.
     */
    public function status(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $submission = Submission::where('user_id', $user->id)
            ->where('challenge_title', $request->challenge_title)
            ->first();

        if (!$submission) {
            return response()->json(['success' => true, 'submission' => null]);
        }

        return response()->json([
            'success'    => true,
            'submission' => [
                'id'         => $submission->id,
                'status'     => $submission->status,
                'score'      => $submission->score,
                'feedback'   => $submission->feedback,
                'file_name'  => $submission->file_name,
                'created_at' => $submission->created_at->format('d/m/Y H:i'),
                'reviewed_at' => $submission->reviewed_at?->format('d/m/Y H:i'),
            ],
        ]);
    }

    /**
     * Get all submissions for the authenticated user.
     */
    public function mySubmissions()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([]);
        }

        $submissions = Submission::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($s) => [
                'id'                   => $s->id,
                'challenge_title'      => $s->challenge_title,
                'challenge_area'       => $s->challenge_area,
                'challenge_difficulty' => $s->challenge_difficulty,
                'status'               => $s->status,
                'score'                => $s->score,
                'feedback'             => $s->feedback,
                'file_name'            => $s->file_name,
                'created_at'           => $s->created_at->format('d/m/Y H:i'),
                'reviewed_at'          => $s->reviewed_at?->format('d/m/Y H:i'),
            ]);

        return response()->json($submissions);
    }

    /**
     * Send a discussion message.
     */
    public function sendMessage(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $request->validate([
            'submission_id' => 'required|integer|exists:submissions,id',
            'message'       => 'required|string|max:2000',
        ]);

        $submission = Submission::findOrFail($request->submission_id);

        // Ensure the user owns this submission or is a mentor
        if ($submission->user_id !== $user->id && !$user->isMentor()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
        }

        $msg = SubmissionMessage::create([
            'submission_id' => $submission->id,
            'user_id'       => $user->id,
            'message'       => $request->message,
        ]);

        // Send notification to the other party
        if ($user->isMentor()) {
            \App\Models\Notificacion::create([
                'tipo' => 'Chat',
                'mensaje' => "Nuevo mensaje del mentor en tu reto '{$submission->challenge_title}'.",
                'color' => 'blue',
            ])->users()->attach($submission->user_id);
        } else {
            // Student sends msg, could notify mentor if needed (handled in UI with unread badge)
            // Or create a notification for mentor.
        }

        return response()->json([
            'success' => true,
            'message'  => [
                'id'         => $msg->id,
                'message'    => $msg->message,
                'user_id'    => $msg->user_id,
                'user_name'  => $user->name,
                'created_at' => $msg->created_at->format('d/m/Y H:i'),
            ],
        ]);
    }

    /**
     * Get discussion messages for a submission.
     */
    public function getThreads(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([]);
        }

        $submission = Submission::with('messages.user')->findOrFail($request->submission_id);

        // Ensure access
        if ($submission->user_id !== $user->id && !$user->isMentor()) {
            return response()->json([]);
        }

        $messages = $submission->messages->map(fn($m) => [
            'id'         => $m->id,
            'message'    => $m->message,
            'user_id'    => $m->user_id,
            'user_name'  => $m->user->name,
            'created_at' => $m->created_at->format('d/m/Y H:i'),
        ]);

        return response()->json($messages);
    }

    /**
     * Grade a submission (Mentor only).
     */
    public function grade(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isMentor()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 401);
        }

        $request->validate([
            'submission_id' => 'required|integer|exists:submissions,id',
            'score'         => 'required|integer|min:0|max:100',
            'feedback'      => 'nullable|string', // Allow null feedback as chat takes over
        ]);

        $submission = Submission::findOrFail($request->submission_id);

        $submission->update([
            'status'      => 'revisado',
            'score'       => $request->score,
            'feedback'    => $request->feedback,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        // Find the corresponding AlumnoReto
        $reto = \App\Models\Reto::where('titulo', $submission->challenge_title)->first();
        if ($reto) {
            $alumnoReto = AlumnoReto::where('user_id', $submission->user_id)
                ->where('reto_id', $reto->id)
                ->first();

            if ($alumnoReto) {
                if ($request->score >= 70) {
                    $alumnoReto->update(['status' => AlumnoReto::STATUS_ENTREGADO]);
                    
                    // Notificar éxito
                    \App\Models\Notificacion::create([
                        'tipo' => 'Reto',
                        'mensaje' => "¡Reto Aprobado! Tu reto '{$submission->challenge_title}' ha sido calificado con {$request->score}/100.",
                        'color' => 'green',
                    ])->users()->attach($submission->user_id);
                    
                } else {
                    // Si reprobó pero tiene tiempo
                    if ($alumnoReto->remaining_minutes > 0) {
                        $alumnoReto->update([
                            'status' => AlumnoReto::STATUS_PROGRESO,
                            'expires_at' => now()->addMinutes($alumnoReto->remaining_minutes),
                        ]);
                        
                        // Notificar mejora
                        \App\Models\Notificacion::create([
                            'tipo' => 'Mentor',
                            'mensaje' => "Mejora requerida en '{$submission->challenge_title}'. Obtuviste {$request->score}/100. Revisa el feedback y vuelve a enviarlo. Te quedan {$alumnoReto->remaining_minutes} minutos.",
                            'color' => 'orange',
                        ])->users()->attach($submission->user_id);
                        
                    } else {
                        // Si reprobó y NO tiene tiempo
                        $alumnoReto->update([
                            'status' => AlumnoReto::STATUS_FALLADO,
                            'blocked_until' => now()->addHours(AlumnoReto::BLOCK_HOURS),
                        ]);
                        
                        // Notificar fallo
                        \App\Models\Notificacion::create([
                            'tipo' => 'Reto',
                            'mensaje' => "Reto Fallado: '{$submission->challenge_title}' obtuvo {$request->score}/100 y no tienes tiempo restante. Reto bloqueado por 72h.",
                            'color' => 'red',
                        ])->users()->attach($submission->user_id);
                    }
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Calificación guardada exitosamente.',
            'submission' => $submission
        ]);
    }

    /**
     * Serve or download the submission file.
     */
    public function serveFile($id)
    {
        $user = Auth::user();
        if (!$user) abort(401);

        $submission = Submission::findOrFail($id);
        
        // Ensure access (owner or mentor)
        if ($submission->user_id !== $user->id && !$user->isMentor()) {
            abort(403);
        }

        $path = storage_path('app/public/' . $submission->file_path);
        
        if (!file_exists($path)) {
            abort(404);
        }

        if (request()->has('download')) {
            return response()->download($path, $submission->file_name);
        }

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="' . $submission->file_name . '"'
        ]);
    }

    /**
     * Handle explicit retry request from student.
     */
    public function retry(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $request->validate([
            'challenge_title' => 'required|string',
        ]);

        $submission = Submission::where('user_id', $user->id)
            ->where('challenge_title', $request->challenge_title)
            ->first();

        if ($submission && $submission->score !== null && $submission->score < 70) {
            // Delete physical file
            if ($submission->file_path && \Storage::disk('public')->exists($submission->file_path)) {
                \Storage::disk('public')->delete($submission->file_path);
            }
            
            // Clean database reference and update status
            $submission->update([
                'file_path' => null,
                'file_name' => null,
                'status'    => 'devuelto',
            ]);

            // Mark 'Mejora requerida' notification as read to clean UI
            $notif = \App\Models\Notificacion::where('tipo', 'Mentor')
                ->where('mensaje', 'like', "%{$request->challenge_title}%")
                ->first();

            if ($notif) {
                $user->notificaciones()->updateExistingPivot($notif->id, ['read_at' => now()]);
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'No es posible reintentar este reto.'], 403);
    }
}

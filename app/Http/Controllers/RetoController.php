<?php

namespace App\Http\Controllers;

use App\Models\Reto;
use App\Models\Carrera;
use App\Models\Notificacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RetoController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isMentor()) {
            return response()->json(['success' => false, 'message' => 'No autorizado'], 401);
        }

        $request->validate([
            'reto_id' => 'nullable|integer|exists:retos,id',
            'titulo' => 'required|string|max:255',
            'carrera_id' => 'required|integer|exists:carreras,id',
            'dif' => 'required|string|in:12h,24h,48h,72h',
            'instrucciones_tipo' => 'required|string|in:texto,archivo',
            'contenido_texto' => 'nullable|string',
            'archivo_instrucciones' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'tags' => 'nullable|json',
            'status' => 'required|string|in:borrador,publicado'
        ]);

        if (!$request->reto_id) {
            $request->validate([
                'titulo' => 'unique:retos,titulo'
            ]);
        }

        $carrera = Carrera::findOrFail($request->carrera_id);

        if ($request->reto_id) {
            $reto = Reto::findOrFail($request->reto_id);
            if ($reto->mentor_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'No autorizado'], 403);
            }
        } else {
            $reto = new Reto();
        }
        $reto->titulo = $request->titulo;
        $reto->carrera_id = $carrera->id;
        $reto->carrera = $carrera->nombre;
        $reto->dif = $request->dif;
        $reto->instrucciones_tipo = $request->instrucciones_tipo;
        $reto->contenido_texto = $request->contenido_texto;
        $reto->tags = $request->tags ? json_decode($request->tags) : [];
        $reto->status = $request->status;
        $reto->mentor_id = $user->id;
        
        // Asignar categoría básica en base a la dificultad
        $catMap = ['12h' => 'Basico', '24h' => 'Intermedio', '48h' => 'Avanzado', '72h' => 'Experto'];
        $reto->cat = $catMap[$request->dif] ?? 'Intermedio';

        if ($request->hasFile('archivo_instrucciones')) {
            $path = $request->file('archivo_instrucciones')->store('retos_instrucciones', 'public');
            $reto->archivo_instrucciones = $path;
        }

        $reto->save();

        if ($reto->status === 'publicado') {
            // Notificar a alumnos de esa carrera
            $notif = Notificacion::create([
                'tipo' => 'Reto Nuevo',
                'mensaje' => "El mentor {$user->name} ha publicado el reto '{$reto->titulo}' para tu carrera.",
                'color' => 'naranja'
            ]);

            // Obtener alumnos de la carrera seleccionada
            // Suponemos que los alumnos tienen vocational_area o carrera en su perfil
            $alumnosIds = User::where('role', 'alumno')
                ->whereHas('alumno', function($q) use ($carrera) {
                    $q->where('vocational_area', 'like', "%{$carrera->nombre}%");
                })->pluck('id');
                
            // Si no hay filtro exacto, podríamos mandar a todos los alumnos o ajustar la lógica
            if ($alumnosIds->count() > 0) {
                $notif->users()->attach($alumnosIds);
            } else {
                // Fallback: Notificar a todos los alumnos
                $allAlumnosIds = User::where('role', 'alumno')->pluck('id');
                $notif->users()->attach($allAlumnosIds);
            }
        }

        return response()->json([
            'success' => true,
            'message' => $reto->status === 'publicado' ? '¡Reto publicado con éxito!' : 'Borrador guardado exitosamente.',
            'reto' => $reto
        ]);
    }
}

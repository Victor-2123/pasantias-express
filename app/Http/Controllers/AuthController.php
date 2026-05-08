<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Mentor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showAuth()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:8',
            'role'     => 'required|in:alumno,mentor',
        ]);

        $credentials = $request->only('email', 'password');
        $role = $request->input('role');

        if (!Auth::attempt(array_merge($credentials, ['role' => $role]))) {
            throw ValidationException::withMessages([
                'email' => 'Credenciales incorrectas o rol no coincide.',
            ]);
        }

        $request->session()->regenerate();

        return response()->json([
            'redirect' => $this->redirectUrlByRole(Auth::user()),
            'message'  => '¡Bienvenido de vuelta, ' . Auth::user()->name . '!',
        ]);
    }

    public function register(Request $request)
    {
        $rules = [
            'name'     => ['required', 'string', 'max:100', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/'],
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'min:8', 'confirmed', 'regex:/^(?=.*[A-Z])(?=.*\d).+$/'],
            'role'     => 'required|in:alumno,mentor',
        ];

        $messages = [
            'name.regex' => 'El nombre solo puede contener letras y espacios.'
        ];

        if ($request->input('role') === 'mentor') {
            $rules['cedula_profesional'] = 'nullable|string|max:20';
            $rules['linkedin_url']       = 'nullable|url|max:255';
            $rules['especialidad']       = 'nullable|string|max:100';
        }

        $validated = $request->validate($rules, $messages);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        if ($validated['role'] === 'alumno') {
            Alumno::create(['user_id' => $user->id]);
        } else {
            Mentor::create([
                'user_id'            => $user->id,
                'cedula_profesional' => $request->input('cedula_profesional'),
                'linkedin_url'       => $request->input('linkedin_url'),
                'especialidad'       => $request->input('especialidad'),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'redirect' => $this->redirectUrlByRole($user),
            'message'  => '¡Cuenta creada! Bienvenido, ' . $user->name . '.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    private function redirectByRole(User $user)
    {
        return redirect($this->redirectUrlByRole($user));
    }

    private function redirectUrlByRole(User $user): string
    {
        return $user->isAlumno() ? '/dashboard/alumno' : '/dashboard/mentor';
    }
}

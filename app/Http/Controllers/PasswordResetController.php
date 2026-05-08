<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    // Step 1 – Verify email exists and send code
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->input('email');
        $user  = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'error' => 'No encontramos una cuenta con ese correo electrónico.',
            ], 422);
        }

        // Generate 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Save to DB (delete old ones first)
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        DB::table('password_reset_tokens')->insert([
            'email'      => $email,
            'token'      => $code,
            'created_at' => now(),
        ]);

        // Send email
        Mail::to($email)->send(new PasswordResetCode($code, $user->name));

        return response()->json([
            'message' => 'Código enviado correctamente.',
            'email'   => $email,
        ]);
    }

    // Step 2 – Verify the code
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|digits:6',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->input('email'))
            ->where('token',  $request->input('code'))
            ->first();

        if (!$record) {
            return response()->json([
                'error' => 'Código incorrecto. Verifica e intenta de nuevo.',
            ], 422);
        }

        if (now()->diffInMinutes($record->created_at) > 15) {
            return response()->json([
                'error' => 'El código ha expirado. Solicita uno nuevo.',
            ], 422);
        }

        return response()->json(['message' => 'Código válido.']);
    }

    // Step 3 – Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email',
            'code'                  => 'required|digits:6',
            'password'              => ['required', 'min:8', 'confirmed', 'regex:/^(?=.*[A-Z])(?=.*\d).+$/'],
        ], [
            'password.regex' => 'La contraseña debe tener al menos una mayúscula y un número.',
        ]);

        // Re-verify code
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->input('email'))
            ->where('token',  $request->input('code'))
            ->first();

        if (!$record || now()->diffInMinutes($record->created_at) > 15) {
            return response()->json([
                'error' => 'Sesión inválida o expirada. Comienza de nuevo.',
            ], 422);
        }

        $user = User::where('email', $request->input('email'))->first();

        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado.'], 422);
        }

        $user->update(['password' => Hash::make($request->input('password'))]);

        // Delete used code
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return response()->json([
            'message' => '¡Contraseña actualizada exitosamente!',
        ]);
    }
}

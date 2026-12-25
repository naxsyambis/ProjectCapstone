<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email'        => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
            'nomor_hp'     => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create($data);

        return response()->json([
            'message'        => 'Registrasi berhasil.',
            'user'           => $user->fresh(),
            'token'          => $user->createToken('auth_token')->plainTextToken,
            'has_assessment' => false,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        return response()->json([
            'message'        => 'Login berhasil.',
            'user'           => array_merge($user->toArray(), [
                'profil_lengkap' => $user->anak()->exists(),
            ]),
            'token'          => $user->createToken('auth_token')->plainTextToken,
            'has_assessment' => $user->assessments()->exists(),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json(array_merge($user->toArray(), [
            'profil_lengkap' => $user->anak()->exists(),
        ]));
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
        
    }

    /**
     * Kirim tautan atur ulang kata sandi.
     * Respons SELALU sama (email terdaftar atau tidak) agar email tidak bisa ditebak.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            Password::sendResetLink(['email' => $data['email']]);
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json([
            'message' => 'Jika email terdaftar, tautan atur ulang kata sandi telah dikirim.',
        ]);
    }

    /**
     * Atur ulang kata sandi memakai token dari email.
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'token'    => ['required', 'string'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset($data, function (User $user, string $password) {
            $user->forceFill(['password' => $password])
                ->setRememberToken(Str::random(60));
            $user->save();

            // Cabut semua token login lama supaya sesi di perangkat lain keluar.
            $user->tokens()->delete();

            event(new PasswordReset($user));
        });

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => ['Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.'],
            ]);
        }

        return response()->json([
            'message' => 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.',
        ]);
    }
}
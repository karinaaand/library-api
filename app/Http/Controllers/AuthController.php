<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\JwtToken;
use Dedoc\Scramble\Attributes\BodyParameter;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

#[Group('1. Login Petugas', 'Dipakai petugas untuk masuk ke sistem dan mendapatkan token. Token ini dipakai untuk membuka endpoint lainnya.', weight: 1)]
class AuthController extends Controller
{
    #[Endpoint(title: 'Register petugas baru', description: 'Membuat akun petugas baru. Setelah berhasil, sistem langsung memberi token login.')]
    #[BodyParameter('name', 'Nama petugas.', example: 'Admin Perpustakaan')]
    #[BodyParameter('email', 'Email petugas. Harus unik.', example: 'admin@library.test')]
    #[BodyParameter('password', 'Password minimal 8 karakter.', example: 'password')]
    public function register(Request $request, JwtToken $jwt): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::query()->create($data);

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'user' => $user,
            'token' => $jwt->issue($user),
        ], 201);
    }

    #[Endpoint(title: 'Login petugas', description: 'Masukkan email dan password. Jika benar, respons berisi access_token. Pakai token itu sebagai Bearer token di endpoint lain.')]
    #[BodyParameter('email', 'Email petugas.', example: 'admin@library.test')]
    #[BodyParameter('password', 'Password petugas.', example: 'password')]
    public function login(Request $request, JwtToken $jwt): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        return response()->json([
            'message' => 'Login berhasil.',
            'user' => $user,
            'token' => $jwt->issue($user),
        ]);
    }

    #[Endpoint(title: 'Lihat petugas yang sedang login', description: 'Mengecek token yang sedang dipakai dan menampilkan data petugasnya.')]
    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    #[Endpoint(title: 'Refresh token', description: 'Mencabut token lama dan membuat token baru. Dipakai saat token hampir habis masa berlaku.')]
    public function refresh(Request $request, JwtToken $jwt): JsonResponse
    {
        return response()->json([
            'message' => 'Token berhasil diperbarui.',
            'token' => $jwt->refresh($request->attributes->get('auth_token')),
        ]);
    }

    #[Endpoint(title: 'Logout petugas', description: 'Mencabut token yang sedang dipakai. Setelah logout, token lama tidak bisa dipakai lagi.')]
    public function logout(Request $request, JwtToken $jwt): JsonResponse
    {
        $jwt->revoke($request->attributes->get('auth_token'));

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}

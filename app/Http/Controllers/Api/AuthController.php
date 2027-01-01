<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string', 'max:72'],
            'perangkat' => ['required', 'string', 'max:100'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
        ], ['phone' => 'Nomor HP', 'password' => 'Kata sandi', 'perangkat' => 'Nama perangkat']);

        $user = User::where('phone', User::normalizePhone($data['phone']))->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Nomor HP atau kata sandi salah.'], 401);
        }

        return response()->json([
            'token' => $user->createToken($data['perangkat'])->plainTextToken,
            'user' => $user->only(['id', 'name', 'phone', 'role']),
        ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user()->only(['id', 'name', 'phone', 'role']));
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 401, 'Token aktif wajib dikirim.');
        $token->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }
}

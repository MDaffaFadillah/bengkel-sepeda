<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        $semua_user = User::orderBy('name')->paginate(10);

        return view('pengguna.index', compact('semua_user'));
    }

    public function create()
    {
        return view('pengguna.form', ['user' => new User]);
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request, new User));

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('pengguna.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);
        DB::transaction(function () use ($request, $user, $data): void {
            $aktor = User::lockForUpdate()->findOrFail($request->user()->id);
            abort_unless($aktor->role === 'admin', 403);
            $terkunci = $aktor->is($user) ? $aktor : User::lockForUpdate()->findOrFail($user->id);

            if ($aktor->is($user) && $data['role'] !== 'admin') {
                throw ValidationException::withMessages(['role' => 'Peran akun sendiri tidak dapat diturunkan.']);
            }

            if (! isset($data['password'])) {
                unset($data['password']);
            }

            $terkunci->update($data);
        }, 3);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diubah.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->is($user)) {
            return back()->with('error', 'Akun sendiri tidak dapat dihapus.');
        }

        try {
            DB::transaction(function () use ($request, $user): void {
                $aktor = User::lockForUpdate()->findOrFail($request->user()->id);
                abort_unless($aktor->role === 'admin', 403);
                User::lockForUpdate()->findOrFail($user->id)->delete();
            }, 3);
        } catch (QueryException $exception) {
            if (! in_array($exception->getCode(), ['23000', '23503'], true)) {
                throw $exception;
            }

            return back()->with('error', 'Pengguna masih tercatat sebagai pencatat order.');
        }

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, User $user): array
    {
        if (is_string($request->input('phone'))) {
            $request->merge(['phone' => User::normalizePhone($request->input('phone'))]);
        }

        $emailUnik = Rule::unique('users', 'email');
        $phoneUnik = Rule::unique('users', 'phone');
        if ($user->exists) {
            $emailUnik->ignore($user);
            $phoneUnik->ignore($user);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', $emailUnik],
            'phone' => ['required', 'string', 'regex:/^08[0-9]{8,13}$/', $phoneUnik],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'confirmed'],
            'role' => ['required', Rule::in(User::ROLE)],
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai.',
            'phone.regex' => 'Masukkan nomor HP dengan awalan 08.',
            'phone.unique' => 'Nomor HP sudah dipakai.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'role.in' => 'Peran harus Admin atau Petugas.',
        ], ['name' => 'Nama', 'email' => 'Email', 'phone' => 'Nomor HP', 'password' => 'Kata sandi', 'role' => 'Peran']);
    }
}

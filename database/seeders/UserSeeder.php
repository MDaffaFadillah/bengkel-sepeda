<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $password = config('bengkel.demo_password');
        if (! is_string($password) || $password === '') {
            $this->command?->warn('Isi BENGKEL_DEMO_PASSWORD untuk membuat akun simulasi.');

            return;
        }

        foreach ([
            ['Admin', 'admin@bengkel.test', '081000000001', 'admin'],
            ['Petugas A', 'petugas.a@bengkel.test', '081000000002', 'petugas'],
            ['Petugas B', 'petugas.b@bengkel.test', '081000000003', 'petugas'],
        ] as [$name, $email, $phone, $role]) {
            User::firstOrCreate(['phone' => $phone], [
                'name' => $name,
                'email' => $email,
                'role' => $role,
                'password' => $password,
            ]);
        }
    }
}

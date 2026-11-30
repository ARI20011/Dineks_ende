<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = config('admin.super_admin.username');
        $name = config('admin.super_admin.name');
        $email = config('admin.super_admin.email');
        $password = config('admin.super_admin.password');

        if (! is_string($username) || $username === ''
            || ! is_string($email) || $email === ''
            || ! is_string($password) || strlen($password) < 12) {
            throw new RuntimeException('Set ADMIN_SUPER_USERNAME, ADMIN_SUPER_EMAIL, and an ADMIN_SUPER_PASSWORD with at least 12 characters before creating the first super admin.');
        }

        $user = User::query()->firstOrCreate(
            ['username' => $username],
            [
                'nama' => $name,
                'email' => $email,
                'password_hash' => $password,
                'role' => 'super_admin',
                'aktif' => true,
            ],
        );

        if ($user->role !== 'super_admin') {
            throw new RuntimeException('The configured bootstrap username already belongs to a non-super-admin account. Choose a new ADMIN_SUPER_USERNAME.');
        }
    }
}

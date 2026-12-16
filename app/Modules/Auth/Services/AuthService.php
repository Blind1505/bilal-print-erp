<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Models\UserModel;

class AuthService
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Proses login user.
     */
    public function login(string $username, string $password): array
    {
        $username = trim($username);

        if ($username === '') {
            return [
                'success' => false,
                'message' => 'Username wajib diisi.',
            ];
        }

        if ($password === '') {
            return [
                'success' => false,
                'message' => 'Password wajib diisi.',
            ];
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Username atau password salah.',
            ];
        }

        /**
         * User nonaktif tidak boleh login.
         */
        if (!(bool) $user['is_active']) {
            return [
                'success' => false,
                'message' => 'User tidak aktif.',
            ];
        }

        /**
         * Verifikasi password menggunakan password_hash().
         */
        if (!password_verify($password, $user['password'])) {
            return [
                'success' => false,
                'message' => 'Username atau password salah.',
            ];
        }

        /**
         * Regenerasi session ID setelah login
         * untuk mencegah session fixation.
         */
        session()->regenerate(true);

        session()->set([
            'user_id'   => (int) $user['id'],
            'name'      => $user['name'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        return [
            'success'  => true,
            'message'  => 'Login berhasil.',
            'redirect' => $this->getRedirectByRole($user['role']),
        ];
    }

    /**
     * Tentukan halaman tujuan berdasarkan role user.
     */
    protected function getRedirectByRole(string $role): string
    {
        return match ($role) {
            'owner'    => '/dashboard',
            'admin'    => '/dashboard',
            'operator' => '/production',
            'gudang'   => '/gudang',
            default    => '/dashboard',
        };
    }

    /**
     * Logout user.
     */
    public function logout(): void
    {
        session()->destroy();
    }
}
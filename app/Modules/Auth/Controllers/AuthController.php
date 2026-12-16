<?php

namespace App\Modules\Auth\Controllers;

use App\Controllers\BaseController;
use App\Modules\Auth\Services\AuthService;

class AuthController extends BaseController
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /**
     * Menampilkan halaman login.
     */
    public function index()
    {
        /**
         * Jika user sudah login, jangan tampilkan
         * halaman login lagi.
         */
        if (session()->get('logged_in') === true) {
            return $this->redirectByRole(
                (string) session()->get('role')
            );
        }

        return view('App\Modules\Auth\Views\login', [
            'title' => 'Login ERP',
        ]);
    }

    /**
     * Proses login.
     */
    public function login()
    {
        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');

        $result = $this->authService->login(
            $username,
            $password
        );

        if (!$result['success']) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $result['message']);
        }

        return redirect()->to($result['redirect']);
    }

    /**
     * Logout.
     */
    public function logout()
    {
        $this->authService->logout();

        return redirect()
            ->to('/login')
            ->with('success', 'Anda berhasil logout.');
    }

    /**
     * Redirect berdasarkan role.
     */
    protected function redirectByRole(string $role)
    {
        return match ($role) {
            'owner'    => redirect()->to('/dashboard'),
            'admin'    => redirect()->to('/dashboard'),
            'operator' => redirect()->to('/production'),
            'gudang'   => redirect()->to('/gudang'),
            default    => redirect()
                ->to('/login')
                ->with('error', 'Role user tidak valid.'),
        };
    }
}
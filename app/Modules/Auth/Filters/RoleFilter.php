<?php

namespace App\Modules\Auth\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Jalankan sebelum request diproses.
     */
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        /**
         * Role user yang sedang login.
         */
        $userRole = (string) session()->get('role');

        /**
         * Role yang diizinkan dari route.
         *
         * Contoh:
         * ['admin']
         * ['admin', 'owner']
         * ['operator']
         */
        $allowedRoles = $arguments ?? [];

        /**
         * Jika route tidak menentukan role,
         * jangan lakukan pembatasan role.
         */
        if (empty($allowedRoles)) {
            return null;
        }

        /**
         * Role user tidak termasuk yang diizinkan.
         */
        if (!in_array($userRole, $allowedRoles, true)) {
            $redirect = match ($userRole) {
                'owner', 'admin' => '/dashboard',
                'operator'      => '/production',
                'gudang'        => '/gudang',
                default         => '/login',
            };

            return redirect()
                ->to($redirect)
                ->with(
                    'error',
                    'Anda tidak memiliki akses ke halaman tersebut.'
                );
        }

        /**
         * Role diizinkan.
         */
        return null;
    }

    /**
     * Jalankan setelah request selesai.
     */
    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses setelah request untuk tahap ini.
    }
}
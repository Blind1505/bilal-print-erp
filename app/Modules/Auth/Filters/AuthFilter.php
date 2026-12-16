<?php

namespace App\Modules\Auth\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        if (session()->get('logged_in') !== true) {
            return redirect()
                ->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

   public function after(
    RequestInterface $request,
    ResponseInterface $response,
    $arguments = null
) {
    $response
        ->setHeader(
            'Cache-Control',
            'no-store, no-cache, must-revalidate, max-age=0'
        )
        ->setHeader('Pragma', 'no-cache')
        ->setHeader('Expires', '0');
}
}
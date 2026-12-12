<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Menolak akses ke rute privat bagi pengguna yang belum login.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('isLoggedIn') === true) {
            return null;
        }

        // Simpan tujuan awal (hanya path internal, mencegah open redirect).
        if ($request->is('get')) {
            session()->set('intended', '/' . ltrim(uri_string(), '/'));
        }

        return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

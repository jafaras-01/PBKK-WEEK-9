<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Otorisasi berbasis peran. Pemakaian di rute: ['filter' => 'role:admin'].
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role = (string) session()->get('role');

        if ($arguments === null || in_array($role, $arguments, true)) {
            return null;
        }

        return redirect()->to('/')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

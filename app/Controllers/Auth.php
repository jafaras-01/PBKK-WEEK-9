<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn') === true) {
            return redirect()->to('/');
        }

        return view('auth/login', ['title' => 'Masuk']);
    }

    public function attempt(): RedirectResponse
    {
        // Pembatasan brute-force: maksimal 5 percobaan per menit per IP.
        if (! service('throttler')->check('login_' . md5($this->request->getIPAddress()), 5, MINUTE)) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam 1 menit.');
        }

        $rules = [
            'username' => ['label' => 'Username', 'rules' => 'required|max_length[50]'],
            'password' => ['label' => 'Password', 'rules' => 'required|max_length[72]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->findByUsername((string) $this->request->getPost('username'));

        // Pesan error generik agar tidak membocorkan keberadaan username.
        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate(); // cegah session fixation
        session()->set([
            'isLoggedIn' => true,
            'userId'     => (int) $user['id'],
            'username'   => $user['username'],
            'fullName'   => $user['full_name'],
            'role'       => $user['role'],
        ]);

        $intended = (string) session()->get('intended');
        session()->remove('intended');

        return redirect()->to($this->resolveTarget($intended, $user['role']))
            ->with('success', 'Selamat datang, ' . $user['full_name'] . '!');
    }

    /**
     * Tentukan tujuan setelah login. Hanya path internal yang diterima
     * (cegah open redirect), dan area /admin hanya untuk admin.
     */
    private function resolveTarget(string $intended, string $role): string
    {
        $isInternal = preg_match('#^/(?!/)#', $intended) === 1;
        $allowed    = $role === 'admin' || ! str_starts_with($intended, '/admin');

        if ($isInternal && $allowed) {
            return $intended;
        }

        return $role === 'admin' ? '/admin/dashboard' : '/';
    }

    public function register(): string
    {
        return view('auth/register', ['title' => 'Daftar Anggota']);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'full_name' => ['label' => 'Nama lengkap',     'rules' => 'required|min_length[3]|max_length[100]'],
            'username'  => ['label' => 'Username',         'rules' => 'required|alpha_dash|min_length[4]|max_length[50]|is_unique[users.username]'],
            'password'  => ['label' => 'Password',         'rules' => 'required|min_length[8]|max_length[72]'],
            'passconf'  => ['label' => 'Ulangi password',  'rules' => 'required|matches[password]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Role selalu 'member' di sini: tidak pernah dibaca dari input (cegah mass assignment).
        (new UserModel())->insert([
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'username'  => (string) $this->request->getPost('username'),
            'password'  => (string) $this->request->getPost('password'),
            'role'      => 'member',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }
}

<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = service('session');
        if (!$session->get('is_logged_in')) {
            $session->setFlashdata('error', 'Silakan masuk (login) terlebih dahulu untuk mengakses halaman tersebut.');
            return redirect()->to(base_url('auth/login'));
        }

        // Cek argument role jika ditentukan
        if (!empty($arguments)) {
            $role = $session->get('user_role');
            if (!in_array($role, $arguments)) {
                $session->setFlashdata('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
                return redirect()->to(base_url('dashboard'));
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}

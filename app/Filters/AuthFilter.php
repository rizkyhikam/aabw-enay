<?php

namespace App\Filters;

use App\Models\ModelUser;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        $user = (new ModelUser())->find(session()->get('id_user'));
        if (!$user) {
            session()->destroy();
            return redirect()->to(site_url('login'));
        }

        if (session()->get('nama') !== $user->nama
            || session()->get('username') !== $user->username
            || session()->get('level') !== $user->level) {
            session()->set([
                'nama'     => $user->nama,
                'username' => $user->username,
                'level'    => $user->level,
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}

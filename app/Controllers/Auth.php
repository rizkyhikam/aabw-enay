<?php

namespace App\Controllers;

use App\Models\ModelUser;

class Auth extends BaseController
{
    function __construct()
    {
        $this->objUser = new ModelUser();
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(site_url('/'));
        }

        if ($this->request->is('post')) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $user = $this->objUser->where('username', $username)->first();

            if ($user && password_verify($password, $user->password)) {
                session()->set([
                    'logged_in' => true,
                    'id_user'   => $user->id_user,
                    'nama'      => $user->nama,
                    'username'  => $user->username,
                    'level'     => $user->level,
                ]);
                return redirect()->to(site_url('/'));
            }

            return redirect()->to(site_url('login'))->with('error', 'Username atau password salah');
        }

        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}

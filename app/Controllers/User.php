<?php

namespace App\Controllers;

use App\Models\ModelUser;

class User extends BaseController
{
    function __construct()
    {
        $this->objUser = new ModelUser();
    }

    public function index()
    {
        $data['dtuser'] = $this->objUser->orderBy('id_user')->findAll();
        return view('user/index', $data);
    }

    public function new()
    {
        return view('user/new');
    }

    public function create()
    {
        $this->objUser->insert([
            'nama'     => $this->request->getVar('nama'),
            'username' => $this->request->getVar('username'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'level'    => $this->request->getVar('level'),
        ]);
        return redirect()->to(site_url('user'))->with('success', 'Data Berhasil di Simpan');
    }

    public function edit($id = null)
    {
        $user = $this->objUser->find($id);

        if (is_object($user)) {
            $data['dtuser'] = $user;
            return view('user/edit', $data);
        }

        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    public function update($id = null)
    {
        $data = [
            'nama'     => $this->request->getVar('nama'),
            'username' => $this->request->getVar('username'),
            'level'    => $this->request->getVar('level'),
        ];

        $password = $this->request->getVar('password');
        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->objUser->update($id, $data);

        if ($id == session()->get('id_user')) {
            $user = $this->objUser->find($id);
            session()->set([
                'nama'     => $user->nama,
                'username' => $user->username,
                'level'    => $user->level,
            ]);
        }

        return redirect()->to(site_url('user'))->with('success', 'Data Berhasil di Update');
    }

    public function delete($id = null)
    {
        if ($id == session()->get('id_user')) {
            return redirect()->to(site_url('user'))->with('error', 'Tidak dapat menghapus akun yang sedang login');
        }

        $this->objUser->delete($id);
        return redirect()->to(site_url('user'))->with('success', 'Data Berhasil Di Hapus');
    }
}

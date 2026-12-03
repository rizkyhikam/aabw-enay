<?php

namespace App\Controllers;

class Akun1 extends BaseController
{
    public function index()
{
    $query = $this->db->query("SELECT * FROM akun1s");
    $data['dtakun1'] = $query->getResult();
    return view('akun1/index', $data);
}

    public function new()
    {
        return view('akun1/new');
    }

    public function store()
    {
        $kode_akun1 = trim((string) $this->request->getVar('kode_akun1'));

        if (!ctype_digit($kode_akun1) || strlen($kode_akun1) != 1) {
            return redirect()->to(site_url('akun1'))->with('error', 'Kode akun 1 harus 1 digit angka.');
        }

        $sudahada = $this->db->table('akun1s')->where('kode_akun1', $kode_akun1)->countAllResults();
        if ($sudahada > 0) {
            return redirect()->to(site_url('akun1'))->with('error', 'Kode akun 1 ' . $kode_akun1 . ' sudah dipakai.');
        }

        $data = [
            'kode_akun1' => $kode_akun1,
            'nama_akun1' => $this->request->getVar('nama_akun1'),
        ];
        $this->db->table('akun1s')->insert($data);
        return redirect()->to(site_url('akun1'))->with('success', 'Data Berhasil di Simpan');
    }

    public function edit($id = null)
    {
        if($id != null) {
            $query = $this->db->table('akun1s')->getWhere(['id_akun1' => $id]);
            if($query->resultID->num_rows > 0){
                $data['dtakun1'] = $query->getRow();
                return view('akun1/edit', $data);
            }else{
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();    
            }
        }else{
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    public function update($id)
    {
        $akun1 = $this->db->table('akun1s')->where('id_akun1', $id)->get()->getRow();
        if (!$akun1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $kode_akun1 = trim((string) $this->request->getVar('kode_akun1'));

        if (!ctype_digit($kode_akun1) || strlen($kode_akun1) != 1) {
            return redirect()->to(site_url('akun1'))->with('error', 'Kode akun 1 harus 1 digit angka.');
        }

        $sudahada = $this->db->table('akun1s')
            ->where('kode_akun1', $kode_akun1)
            ->where('id_akun1 !=', $id)
            ->countAllResults();
        if ($sudahada > 0) {
            return redirect()->to(site_url('akun1'))->with('error', 'Kode akun 1 ' . $kode_akun1 . ' sudah dipakai.');
        }

        $kode_lama = (string) $akun1->kode_akun1;

        $this->db->transBegin();
        try {
            if ($kode_lama !== $kode_akun1) {
                $this->db->table('akun2s')->where('kode_akun1', $kode_lama)->update(['kode_akun1' => $kode_akun1]);
                $this->db->table('akun3s')->where('kode_akun1', $kode_lama)->update(['kode_akun1' => $kode_akun1]);
            }
            $this->db->table('akun1s')->where(['id_akun1' => $id])->update([
                'kode_akun1' => $kode_akun1,
                'nama_akun1' => $this->request->getVar('nama_akun1'),
            ]);
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return redirect()->to(site_url('akun1'))->with('error', 'Gagal mengubah akun: ' . $e->getMessage());
        }

        return redirect()->to(site_url('akun1'))->with('success', 'Data Berhasil di Update');
    }
    
    public function destroy($id) 
    {
        $akun1 = $this->db->table('akun1s')->where('id_akun1', $id)->get()->getRow();
        if (!$akun1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $anak = $this->db->table('akun2s')->where('kode_akun1', $akun1->kode_akun1)->countAllResults();
        if ($anak > 0) {
            return redirect()->to(site_url('akun1'))->with('error', 'Akun ' . $akun1->kode_akun1 . ' tidak bisa dihapus karena masih punya akun 2.');
        }

        $this->db->table('akun1s')->where(['id_akun1' => $id])->delete();
        return redirect()->to(site_url('akun1'))->with('success', 'Data Berhasil Di Hapus');    
    }
}

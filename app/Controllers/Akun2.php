<?php

namespace App\Controllers;
use App\Models\ModelAkun2;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Akun2 extends ResourceController
{
    // inisialisasi objek data
    function __construct()
    {
        $this->objAkun2 = new ModelAkun2();
        $this->db = \Config\Database::connect();
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        // $data['dtakun2'] = $this->objAkun2->findAll();
        $data['dtakun2'] = $this->objAkun2->ambilrelasi();
        return view('akun2/index', $data);
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        //
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        $builder = $this->db->table('akun1s');
        $query = $builder->get();
        $data['dtakun1'] = $query->getResult();
        return view('akun2/new', $data);
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $kode_akun2 = trim((string) $this->request->getVar('kode_akun2'));
        $kode_akun1 = trim((string) $this->request->getVar('kode_akun1'));

        if (!ctype_digit($kode_akun2) || strlen($kode_akun2) != 2) {
            return redirect()->to(site_url('akun2'))->with('error', 'Kode akun 2 harus 2 digit angka.');
        }

        $akun1 = $this->db->table('akun1s')->where('kode_akun1', $kode_akun1)->countAllResults();
        if ($akun1 <= 0) {
            return redirect()->to(site_url('akun2'))->with('error', 'Kode akun 1 (' . $kode_akun1 . ') tidak ditemukan.');
        }

        $sudahada = $this->db->table('akun2s')->where('kode_akun2', $kode_akun2)->countAllResults();
        if ($sudahada > 0) {
            return redirect()->to(site_url('akun2'))->with('error', 'Kode akun 2 ' . $kode_akun2 . ' sudah dipakai.');
        }

        $data = [
            'kode_akun2' => $kode_akun2,
            'nama_akun2' => $this->request->getVar('nama_akun2'),
            'kode_akun1' => $kode_akun1,
        ];
        $this->db->table('akun2s')->insert($data);
        return redirect()->to(site_url('akun2'))->with('success', 'Data Berhasil di Simpan');
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        $builder = $this->db->table('akun1s');
        $query = $builder->get();
        $akun2 = $this->objAkun2->find($id);
        if(is_object($akun2)){
            $data['dtakun2'] = $akun2;
            $data['dtakun1'] = $query->getResult();
            return view('akun2/edit', $data);
        }else{
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $akun2 = $this->objAkun2->find($id);
        if (!$akun2) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $kode_akun2 = trim((string) $this->request->getVar('kode_akun2'));
        $kode_akun1 = trim((string) $this->request->getVar('kode_akun1'));

        if (!ctype_digit($kode_akun2) || strlen($kode_akun2) != 2) {
            return redirect()->to(site_url('akun2'))->with('error', 'Kode akun 2 harus 2 digit angka.');
        }

        $akun1 = $this->db->table('akun1s')->where('kode_akun1', $kode_akun1)->countAllResults();
        if ($akun1 <= 0) {
            return redirect()->to(site_url('akun2'))->with('error', 'Kode akun 1 (' . $kode_akun1 . ') tidak ditemukan.');
        }

        $sudahada = $this->db->table('akun2s')
            ->where('kode_akun2', $kode_akun2)
            ->where('id_akun2 !=', $id)
            ->countAllResults();
        if ($sudahada > 0) {
            return redirect()->to(site_url('akun2'))->with('error', 'Kode akun 2 ' . $kode_akun2 . ' sudah dipakai.');
        }

        $kode_lama = (string) $akun2->kode_akun2;
        $anak = $this->db->table('akun3s')->where('kode_akun2', $kode_lama)->get()->getResult();

        if ($kode_lama !== $kode_akun2) {
            foreach ($anak as $row) {
                $kode_anak_baru = $kode_akun2 . substr((string) $row->kode_akun3, 2);
                $bentrok = $this->db->table('akun3s')
                    ->where('kode_akun3', $kode_anak_baru)
                    ->where('id_akun3 !=', $row->id_akun3)
                    ->countAllResults();
                if ($bentrok > 0) {
                    return redirect()->to(site_url('akun2'))->with('error', 'Gagal: kode akun 3 ' . $kode_anak_baru . ' sudah dipakai akun lain.');
                }
            }
        }

        $this->db->transBegin();
        try {
            foreach ($anak as $row) {
                $kode_anak_lama = (string) $row->kode_akun3;
                $kode_anak_baru = ($kode_lama !== $kode_akun2)
                    ? $kode_akun2 . substr($kode_anak_lama, 2)
                    : $kode_anak_lama;

                if ($kode_anak_lama !== $kode_anak_baru) {
                    $this->db->table('tbl_nilai')->where('kode_akun3', $kode_anak_lama)->update(['kode_akun3' => $kode_anak_baru]);
                    $this->db->table('tbl_nilaipenyesuaian')->where('kode_akun3', $kode_anak_lama)->update(['kode_akun3' => $kode_anak_baru]);
                }

                $this->db->table('akun3s')->where('id_akun3', $row->id_akun3)->update([
                    'kode_akun3' => $kode_anak_baru,
                    'kode_akun2' => $kode_akun2,
                    'kode_akun1' => $kode_akun1,
                ]);
            }

            $this->db->table('akun2s')->where(['id_akun2' => $id])->update([
                'kode_akun2' => $kode_akun2,
                'nama_akun2' => $this->request->getVar('nama_akun2'),
                'kode_akun1' => $kode_akun1,
            ]);
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return redirect()->to(site_url('akun2'))->with('error', 'Gagal mengubah akun: ' . $e->getMessage());
        }

        return redirect()->to(site_url('akun2'))->with('success', 'Data Berhasil di Update');
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $akun2 = $this->objAkun2->find($id);
        if (!$akun2) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $anak = $this->db->table('akun3s')->where('kode_akun2', $akun2->kode_akun2)->countAllResults();
        if ($anak > 0) {
            return redirect()->to(site_url('akun2'))->with('error', 'Akun ' . $akun2->kode_akun2 . ' tidak bisa dihapus karena masih punya akun 3.');
        }

        $this->db->table('akun2s')->where(['id_akun2' => $id])->delete();
        return redirect()->to(site_url('akun2'))->with('success', 'Data Berhasil Di Hapus');
    }
}

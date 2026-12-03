<?php

namespace App\Controllers;

use App\Models\ModelAkun2;
use App\Models\ModelAkun3;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Akun3 extends ResourceController
{
    // inisialisasi objek data
    function __construct()
    {
        $this->objAkun2 = new ModelAkun2();
        $this->objAkun3 = new ModelAkun3();
        $this->db = \Config\Database::connect();
    }

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $data['dtakun3'] = $this->objAkun3->ambilrelasi();
        return view('akun3/index', $data);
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

        $data['dtakun2'] = $this->objAkun2->findAll();
        $data['dtakun1'] = $query->getResult();
        return view('akun3/new', $data);
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $kode_akun3 = trim((string) $this->request->getVar('kode_akun3'));
        $kode_akun2 = substr($kode_akun3, 0, 2);

        if (!ctype_digit($kode_akun3) || strlen($kode_akun3) != 4) {
            return redirect()->to(site_url('akun3'))->with('error', 'Kode akun 3 harus 4 digit angka.');
        }

        $akun2 = $this->objAkun2->where('kode_akun2', $kode_akun2)->first();

        if (!$akun2) {
            return redirect()->to(site_url('akun3'))->with('error', 'Kode akun 2 (' . $kode_akun2 . ') tidak ditemukan. Periksa kembali kode akun 3.');
        }

        $sudahada = $this->db->table('akun3s')->where('kode_akun3', $kode_akun3)->countAllResults();
        if ($sudahada > 0) {
            return redirect()->to(site_url('akun3'))->with('error', 'Kode akun 3 ' . $kode_akun3 . ' sudah dipakai.');
        }

        $data = [
            'kode_akun3' => $kode_akun3,
            'nama_akun3' => $this->request->getVar('nama_akun3'),
            'kode_akun2' => $kode_akun2,
            'kode_akun1' => $akun2->kode_akun1,
        ];
        $this->db->table('akun3s')->insert($data);
        return redirect()->to(site_url('akun3'))->with('success', 'Data Berhasil di Simpan');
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

        $akun2 = $this->objAkun2->findAll();
        $akun3 = $this->objAkun3->find($id);

        if (is_object($akun3)) {
            $data['dtakun3'] = $akun3;
            $data['dtakun2'] = $akun2;
            $data['dtakun1'] = $query->getResult();
            return view('akun3/edit', $data);
        } else {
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
        $akun3 = $this->objAkun3->find($id);
        if (!$akun3) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $kode_akun3 = trim((string) $this->request->getVar('kode_akun3'));
        $kode_akun2 = substr($kode_akun3, 0, 2);

        if (!ctype_digit($kode_akun3) || strlen($kode_akun3) != 4) {
            return redirect()->to(site_url('akun3'))->with('error', 'Kode akun 3 harus 4 digit angka.');
        }

        $akun2 = $this->objAkun2->where('kode_akun2', $kode_akun2)->first();

        if (!$akun2) {
            return redirect()->to(site_url('akun3'))->with('error', 'Kode akun 2 (' . $kode_akun2 . ') tidak ditemukan. Periksa kembali kode akun 3.');
        }

        $sudahada = $this->db->table('akun3s')
            ->where('kode_akun3', $kode_akun3)
            ->where('id_akun3 !=', $id)
            ->countAllResults();
        if ($sudahada > 0) {
            return redirect()->to(site_url('akun3'))->with('error', 'Kode akun 3 ' . $kode_akun3 . ' sudah dipakai.');
        }

        $data = [
            'kode_akun3' => $kode_akun3,
            'nama_akun3' => $this->request->getVar('nama_akun3'),
            'kode_akun2' => $kode_akun2,
            'kode_akun1' => $akun2->kode_akun1,
        ];

        $kode_lama = (string) $akun3->kode_akun3;

        $this->db->transBegin();
        try {
            if ($kode_lama !== $kode_akun3) {
                $this->db->table('tbl_nilai')->where('kode_akun3', $kode_lama)->update(['kode_akun3' => $kode_akun3]);
                $this->db->table('tbl_nilaipenyesuaian')->where('kode_akun3', $kode_lama)->update(['kode_akun3' => $kode_akun3]);
            }
            $this->db->table('akun3s')->where(['id_akun3' => $id])->update($data);
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            return redirect()->to(site_url('akun3'))->with('error', 'Gagal mengubah akun: ' . $e->getMessage());
        }

        return redirect()->to(site_url('akun3'))->with('success', 'Data Berhasil di Update');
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
        $akun3 = $this->objAkun3->find($id);
        if (!$akun3) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $kode_akun3 = (string) $akun3->kode_akun3;
        $dipakai = $this->db->table('tbl_nilai')->where('kode_akun3', $kode_akun3)->countAllResults()
            + $this->db->table('tbl_nilaipenyesuaian')->where('kode_akun3', $kode_akun3)->countAllResults();

        if ($dipakai > 0) {
            return redirect()->to(site_url('akun3'))->with('error', 'Akun ' . $kode_akun3 . ' tidak bisa dihapus karena sudah dipakai di jurnal.');
        }

        $this->db->table('akun3s')->where(['id_akun3' => $id])->delete();
        return redirect()->to(site_url('akun3'))->with('success', 'Data Berhasil Di Hapus');
    }
}

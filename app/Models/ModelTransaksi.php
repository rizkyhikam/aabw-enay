<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelTransaksi extends Model
{
    protected $table            = 'tbl_transaksi';
    protected $primaryKey       = 'id_transaksi';
    // protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    // protected $useSoftDeletes   = false;
    // protected $protectFields    = true;
    protected $allowedFields    = ['kwitansi', 'tanggal', 'deskripsi', 'ketjurnal'];

    // Dates
    protected $useTimestamps = true;
    // protected $dateFormat    = 'datetime';
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    public function noKwitansi()
    {
        $number = $this->db->table('tbl_transaksi')->select('RIGHT(tbl_transaksi.kwitansi,4) as kwitansi', FALSE)
            ->orderBy('kwitansi', 'DESC')->limit(1)->get()->getRowArray();

        if ($number == null) {
            $no = 1;
        } else {
            $no = intval($number['kwitansi']) + 1;
        }

        $nomor_kwitansi = str_pad($no, 4, "0", STR_PAD_LEFT);
        return $nomor_kwitansi;
    }

    public function get_jurnalumum($tglawal, $tglakhir)
    {
        $sql = $this->db->table('tbl_nilai')
            ->join('tbl_transaksi', 'tbl_transaksi.id_transaksi=tbl_nilai.id_transaksi')
            ->join('akun3s', 'akun3s.kode_akun3=tbl_nilai.kode_akun3')
            ->orderBy('id_nilai');
        if ($tglawal & $tglakhir) {
            $sql->where('tanggal >=', $tglawal)->where('tanggal <=', $tglakhir);
        }
        return $sql->get()->getResultObject();
    }

    public function get_posting($tglawal, $tglakhir, $kode_akun3)
    {
        $sql = $this->db->table('tbl_nilai')
            ->join('tbl_transaksi', 'tbl_transaksi.id_transaksi=tbl_nilai.id_transaksi')
            ->join('akun3s', 'akun3s.kode_akun3=tbl_nilai.kode_akun3')
            ->orderBy('akun3s.kode_akun3');
        if ($tglawal && $tglakhir) {
            $sql->where('tanggal >=', $tglawal)->where('tanggal <=', $tglakhir)->where('tbl_nilai.kode_akun3', $kode_akun3);
        }
        return $sql->get()->getResultObject();
    }

    public function get_jpenyesuaian($tglawal, $tglakhir)
    {
        $sql = $this->db->table('tbl_nilaipenyesuaian')
            ->join('tbl_penyesuaian', 'tbl_penyesuaian.id_penyesuaian=tbl_nilaipenyesuaian.id_penyesuaian')
            ->join('akun3s', 'akun3s.kode_akun3=tbl_nilaipenyesuaian.kode_akun3')
            ->selectSum('debit', 'jumdebit')
            ->selectSum('kredit', 'jumkredit')
            ->select('akun3s.kode_akun3, akun3s.nama_akun3, tbl_penyesuaian.tanggal')
            ->groupBy('akun3s.kode_akun3');

        if ($tglawal && $tglakhir) {
            $sql->where('tanggal >=', $tglawal)->where('tanggal <=', $tglakhir);
        }
        $query = $sql->get()->getResultObject();
        return $query;
    }

    public function get_neracasaldo($tglawal, $tglakhir)
    {
        $sql = $this->db->table('tbl_nilai')
            ->join('tbl_transaksi', 'tbl_transaksi.id_transaksi=tbl_nilai.id_transaksi')
            ->join('akun3s', 'akun3s.kode_akun3=tbl_nilai.kode_akun3')
            ->selectSum('debit', 'jumdebit')
            ->selectSum('kredit', 'jumkredit')
            ->select('akun3s.kode_akun3, akun3s.nama_akun3, tbl_transaksi.tanggal, debit, kredit')
            ->groupBy('akun3s.kode_akun3');

        if ($tglawal && $tglakhir) {
            $sql->where('tanggal >=', $tglawal)->where('tanggal <=', $tglakhir);
        }
        $query = $sql->get()->getResultObject();
        return $query;
    }

    public function get_neracalajur($tglawal, $tglakhir)
    {
        $where1 = '';
        $where2 = '';

        if ($tglawal && $tglakhir) {
            $where1 = "where tb3.tanggal >= '" . $tglawal . "' and tb3.tanggal <= '" . $tglakhir . "'";
            $where2 = "where tb4.tanggal >= '" . $tglawal . "' and tb4.tanggal <= '" . $tglakhir . "'";
        }

        $sql = $this->db->query("SELECT * FROM(
            SELECT
                tbak.nama_akun3,
                tb1.kode_akun3,
                tb3.tanggal as tanggal,
                sum(tb1.debit) as jumdebit,
                sum(tb1.kredit) as jumkredit,
                tb2.debit as jumdebits,
                tb2.kredit as jumkredits
            FROM tbl_nilai as tb1
                join tbl_transaksi as tb3 on tb3.id_transaksi = tb1.id_transaksi
                left join tbl_nilaipenyesuaian as tb2 on tb1.kode_akun3 = tb2.kode_akun3
                join akun3s as tbak on tb1.kode_akun3 = tbak.kode_akun3
                " . $where1 . "
                group by tb1.kode_akun3

            UNION

            SELECT
                tbak.nama_akun3,
                tb2.kode_akun3,
                tb4.tanggal as tanggal,
                sum(tb1.debit) as jumdebit,
                sum(tb1.kredit) as jumkredit,
                tb2.debit as jumdebits,
                tb2.kredit as jumkredits

            FROM tbl_nilai as tb1

            right join tbl_nilaipenyesuaian as tb2 on tb1.kode_akun3 = tb2.kode_akun3
            join akun3s as tbak on tb2.kode_akun3 = tbak.kode_akun3
            join tbl_penyesuaian as tb4 on tb4.id_penyesuaian = tb2.id_penyesuaian
            " . $where2 . "
            group by tb2.kode_akun3) as tb1_new
            group by tb1_new.kode_akun3");

        $query = $sql->getResultObject();
        return $query;
    }

    public function get_saldoakun($tglawal, $tglakhir)
    {
        $whereN = '1=1';
        $whereP = '1=1';
        $bindsN = [];
        $bindsP = [];

        if ($tglawal && $tglakhir) {
            $whereN = 't.tanggal BETWEEN ? AND ?';
            $whereP = 'p.tanggal BETWEEN ? AND ?';
            $bindsN = [$tglawal, $tglakhir];
            $bindsP = [$tglawal, $tglakhir];
        }

        $sql = "SELECT
                    a.kode_akun1,
                    a.kode_akun2,
                    a.kode_akun3,
                    a.nama_akun3,
                    COALESCE(n.debit, 0) + COALESCE(p.debit, 0) AS debit,
                    COALESCE(n.kredit, 0) + COALESCE(p.kredit, 0) AS kredit
                FROM akun3s a
                LEFT JOIN (
                    SELECT tb.kode_akun3, SUM(tb.debit) AS debit, SUM(tb.kredit) AS kredit
                    FROM tbl_nilai tb
                    JOIN tbl_transaksi t ON t.id_transaksi = tb.id_transaksi
                    WHERE " . $whereN . "
                    GROUP BY tb.kode_akun3
                ) n ON n.kode_akun3 = a.kode_akun3
                LEFT JOIN (
                    SELECT pb.kode_akun3, SUM(pb.debit) AS debit, SUM(pb.kredit) AS kredit
                    FROM tbl_nilaipenyesuaian pb
                    JOIN tbl_penyesuaian p ON p.id_penyesuaian = pb.id_penyesuaian
                    WHERE " . $whereP . "
                    GROUP BY pb.kode_akun3
                ) p ON p.kode_akun3 = a.kode_akun3
                ORDER BY a.kode_akun3";

        return $this->db->query($sql, array_merge($bindsN, $bindsP))->getResultObject();
    }

    public function get_neraca($tglawal, $tglakhir)
    {
        $whereN = '1=1';
        $whereP = '1=1';
        $bindsN = [];
        $bindsP = [];

        if ($tglawal && $tglakhir) {
            $whereN = 't.tanggal BETWEEN ? AND ?';
            $whereP = 'p.tanggal BETWEEN ? AND ?';
            $bindsN = [$tglawal, $tglakhir];
            $bindsP = [$tglawal, $tglakhir];
        }

        $sql = "SELECT
                    a.kode_akun1,
                    a.kode_akun2,
                    a.kode_akun3,
                    a.nama_akun3,
                    COALESCE(n.debit, 0) + COALESCE(p.debit, 0) AS debit,
                    COALESCE(n.kredit, 0) + COALESCE(p.kredit, 0) AS kredit
                FROM akun3s a
                LEFT JOIN (
                    SELECT tb.kode_akun3, SUM(tb.debit) AS debit, SUM(tb.kredit) AS kredit
                    FROM tbl_nilai tb
                    JOIN tbl_transaksi t ON t.id_transaksi = tb.id_transaksi
                    WHERE " . $whereN . "
                    GROUP BY tb.kode_akun3
                ) n ON n.kode_akun3 = a.kode_akun3
                LEFT JOIN (
                    SELECT pb.kode_akun3, SUM(pb.debit) AS debit, SUM(pb.kredit) AS kredit
                    FROM tbl_nilaipenyesuaian pb
                    JOIN tbl_penyesuaian p ON p.id_penyesuaian = pb.id_penyesuaian
                    WHERE " . $whereP . "
                    GROUP BY pb.kode_akun3
                ) p ON p.kode_akun3 = a.kode_akun3
                WHERE a.kode_akun1 <= 2
                ORDER BY a.kode_akun3";

        return $this->db->query($sql, array_merge($bindsN, $bindsP))->getResultObject();
    }

    public function get_aruskas($tglawal, $tglakhir)
    {
        $where = '1=1';
        $binds = [];

        if ($tglawal && $tglakhir) {
            $where = 't.tanggal BETWEEN ? AND ?';
            $binds = [$tglawal, $tglakhir];
        }

        $sql = "SELECT
                    a.kode_akun3,
                    t.ketjurnal,
                    t.tanggal,
                    n.debit,
                    n.kredit,
                    n.id_status
                FROM tbl_nilai n
                JOIN tbl_transaksi t ON t.id_transaksi = n.id_transaksi
                JOIN akun3s a ON a.kode_akun3 = n.kode_akun3
                WHERE n.kode_akun3 = 1101 AND " . $where . "
                ORDER BY t.tanggal, n.id_nilai";

        return $this->db->query($sql, $binds)->getResultObject();
    }

    public function get_saldokas($tglawal, $tglakhir)
    {
        $where = '1=1';
        $binds = [];

        if ($tglawal && $tglakhir) {
            $where = 't.tanggal BETWEEN ? AND ?';
            $binds = [$tglawal, $tglakhir];
        }

        $sql = "SELECT
                    s.id_status,
                    s.status,
                    SUM(n.debit) AS debit,
                    SUM(n.kredit) AS kredit
                FROM tbl_nilai n
                JOIN tbl_transaksi t ON t.id_transaksi = n.id_transaksi
                JOIN tbl_status s ON s.id_status = n.id_status
                WHERE n.kode_akun3 = 1101 AND " . $where . "
                GROUP BY s.id_status, s.status
                ORDER BY s.id_status";

        return $this->db->query($sql, $binds)->getResultObject();
    }

    public function get_saldokasawal($tglawal)
    {
        if (!$tglawal) {
            return 0;
        }

        $sql = "SELECT COALESCE(SUM(n.debit - n.kredit), 0) AS saldo
                FROM tbl_nilai n
                JOIN tbl_transaksi t ON t.id_transaksi = n.id_transaksi
                WHERE n.kode_akun3 = 1101 AND t.tanggal < ?";

        $row = $this->db->query($sql, [$tglawal])->getRowObject();
        return $row ? (float) $row->saldo : 0;
    }
}

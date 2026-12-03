<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;
use TCPDF;

class LabaRugi extends BaseController
{
    function __construct()
    {
        $this->db           = \Config\Database::connect();
        $this->objTransaksi = new ModelTransaksi();
    }

    private function laporan($tglawal, $tglakhir)
    {
        $rowdata = $this->objTransaksi->get_saldoakun($tglawal, $tglakhir);

        $pendapatan = [];
        $beban = [];
        $totalpendapatan = 0;
        $totalbeban = 0;

        foreach ($rowdata as $row) {
            if ($row->kode_akun1 == 4) {
                $saldo = $row->kredit - $row->debit;
                if ($saldo != 0) {
                    $pendapatan[] = (object) [
                        'kode_akun3' => $row->kode_akun3,
                        'nama_akun3' => $row->nama_akun3,
                        'saldo'      => $saldo,
                    ];
                    $totalpendapatan += $saldo;
                }
            } elseif ($row->kode_akun1 == 5) {
                $saldo = $row->debit - $row->kredit;
                if ($saldo != 0) {
                    $beban[] = (object) [
                        'kode_akun3' => $row->kode_akun3,
                        'nama_akun3' => $row->nama_akun3,
                        'saldo'      => $saldo,
                    ];
                    $totalbeban += $saldo;
                }
            }
        }

        return [
            'dtpendapatan'    => $pendapatan,
            'dtbeban'         => $beban,
            'totalpendapatan' => $totalpendapatan,
            'totalbeban'      => $totalbeban,
            'labarugi'        => $totalpendapatan - $totalbeban,
            'tglawal'         => $tglawal,
            'tglakhir'        => $tglakhir,
        ];
    }

    public function index()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        return view('labarugi/index', $this->laporan($tglawal, $tglakhir));
    }

    public function labarugipdf()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        $html = view('labarugi/labarugipdf', $this->laporan($tglawal, $tglakhir));

        $pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(30, 4, 3);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        $this->response->setContentType('application/pdf');
        $pdf->Output('labarugi.pdf', 'I');
    }
}

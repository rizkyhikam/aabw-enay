<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;
use TCPDF;

class PerubahanModal extends BaseController
{
    function __construct()
    {
        $this->db           = \Config\Database::connect();
        $this->objTransaksi = new ModelTransaksi();
    }

    private function laporan($tglawal, $tglakhir)
    {
        $rowdata = $this->objTransaksi->get_saldoakun($tglawal, $tglakhir);

        $modalawal = 0;
        $prive = 0;
        $totalpendapatan = 0;
        $totalbeban = 0;

        foreach ($rowdata as $row) {
            if ($row->kode_akun3 == 3101) {
                $modalawal = $row->kredit - $row->debit;
            } elseif ($row->kode_akun3 == 3201) {
                $prive = $row->debit - $row->kredit;
            } elseif ($row->kode_akun1 == 4) {
                $totalpendapatan += $row->kredit - $row->debit;
            } elseif ($row->kode_akun1 == 5) {
                $totalbeban += $row->debit - $row->kredit;
            }
        }

        $labarugi = $totalpendapatan - $totalbeban;
        $penambahanmodal = $labarugi - $prive;
        $modalakhir = $modalawal + $penambahanmodal;

        return [
            'modalawal'       => $modalawal,
            'labarugi'        => $labarugi,
            'prive'           => $prive,
            'penambahanmodal' => $penambahanmodal,
            'modalakhir'      => $modalakhir,
            'tglawal'         => $tglawal,
            'tglakhir'        => $tglakhir,
        ];
    }

    public function index()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        return view('perubahanmodal/index', $this->laporan($tglawal, $tglakhir));
    }

    public function perubahanmodalpdf()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        $html = view('perubahanmodal/perubahanmodalpdf', $this->laporan($tglawal, $tglakhir));

        $pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(30, 4, 3);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        $this->response->setContentType('application/pdf');
        $pdf->Output('perubahanmodal.pdf', 'I');
    }
}

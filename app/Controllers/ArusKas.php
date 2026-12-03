<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;
use TCPDF;

class ArusKas extends BaseController
{
    function __construct()
    {
        $this->db           = \Config\Database::connect();
        $this->objTransaksi = new ModelTransaksi();
    }

    private function laporan($tglawal, $tglakhir)
    {
        $rowdata = $this->objTransaksi->get_aruskas($tglawal, $tglakhir);

        $penerimaan = [];
        $pengeluaran = [];
        $totalpenerimaan = 0;
        $totalpengeluaran = 0;
        $setoran = 0;
        $prive = 0;

        foreach ($rowdata as $row) {
            if ($row->id_status == 1) {
                $penerimaan[] = (object) [
                    'keterangan' => $row->ketjurnal,
                    'jumlah'     => $row->debit,
                ];
                $totalpenerimaan += $row->debit;
            } elseif ($row->id_status == 2) {
                $pengeluaran[] = (object) [
                    'keterangan' => $row->ketjurnal,
                    'jumlah'     => $row->kredit,
                ];
                $totalpengeluaran += $row->kredit;
            } elseif ($row->id_status == 3) {
                $setoran += $row->debit;
            } elseif ($row->id_status == 4) {
                $prive += $row->kredit;
            }
        }

        $aruskasusaha = $totalpenerimaan - $totalpengeluaran;
        $aruskasinvestasi = $setoran - $prive;
        $saldoakhir = $aruskasusaha + $aruskasinvestasi;

        return [
            'dtpenerimaan'       => $penerimaan,
            'dtpengeluaran'      => $pengeluaran,
            'totalpenerimaan'    => $totalpenerimaan,
            'totalpengeluaran'   => $totalpengeluaran,
            'aruskasusaha'       => $aruskasusaha,
            'setoran'            => $setoran,
            'prive'              => $prive,
            'aruskasinvestasi'   => $aruskasinvestasi,
            'saldoakhir'         => $saldoakhir,
            'tglawal'            => $tglawal,
            'tglakhir'           => $tglakhir,
        ];
    }

    public function index()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        return view('aruskas/index', $this->laporan($tglawal, $tglakhir));
    }

    public function aruskaspdf()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        $html = view('aruskas/aruskaspdf', $this->laporan($tglawal, $tglakhir));

        $pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(30, 4, 3);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        $this->response->setContentType('application/pdf');
        $pdf->Output('aruskas.pdf', 'I');
    }
}

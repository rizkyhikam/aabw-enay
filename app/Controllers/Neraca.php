<?php

namespace App\Controllers;

use App\Models\ModelTransaksi;
use TCPDF;

class Neraca extends BaseController
{
    function __construct()
    {
        $this->db           = \Config\Database::connect();
        $this->objTransaksi = new ModelTransaksi();
    }

    private function laporan($tglawal, $tglakhir)
    {
        $rowdata = $this->objTransaksi->get_neraca($tglawal, $tglakhir);

        $aktivalancar = [];
        $aktivatetap = [];
        $kewajiban = [];
        $totalaktivalancar = 0;
        $totalaktivatetap = 0;
        $totalkewajiban = 0;

        foreach ($rowdata as $row) {
            if ($row->kode_akun1 == 1) {
                $saldo = $row->debit - $row->kredit;
                if ($saldo != 0) {
                    if ($row->kode_akun2 == 11) {
                        $aktivalancar[] = (object) [
                            'kode_akun3' => $row->kode_akun3,
                            'nama_akun3' => $row->nama_akun3,
                            'saldo'      => $saldo,
                        ];
                        $totalaktivalancar += $saldo;
                    } else {
                        $aktivatetap[] = (object) [
                            'kode_akun3' => $row->kode_akun3,
                            'nama_akun3' => $row->nama_akun3,
                            'saldo'      => $saldo,
                        ];
                        $totalaktivatetap += $saldo;
                    }
                }
            } elseif ($row->kode_akun1 == 2) {
                $saldo = $row->debit - $row->kredit;
                if ($saldo != 0) {
                    $kewajiban[] = (object) [
                        'kode_akun3' => $row->kode_akun3,
                        'nama_akun3' => $row->nama_akun3,
                        'saldo'      => $saldo,
                    ];
                    $totalkewajiban += $saldo;
                }
            }
        }

        $jumlahaktiva = $totalaktivalancar + $totalaktivatetap;
        $modalpemilik = $jumlahaktiva + $totalkewajiban;
        $jumlahkewajibanmodal = $modalpemilik + abs($totalkewajiban);

        return [
            'dtaktivalancar'       => $aktivalancar,
            'dtaktivatetap'        => $aktivatetap,
            'dtkewajiban'          => $kewajiban,
            'totalaktivalancar'    => $totalaktivalancar,
            'totalaktivatetap'     => $totalaktivatetap,
            'jumlahaktiva'         => $jumlahaktiva,
            'totalkewajiban'       => $totalkewajiban,
            'modalpemilik'         => $modalpemilik,
            'jumlahkewajibanmodal' => $jumlahkewajibanmodal,
            'tglawal'              => $tglawal,
            'tglakhir'             => $tglakhir,
        ];
    }

    public function index()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        return view('neraca/index', $this->laporan($tglawal, $tglakhir));
    }

    public function neracapdf()
    {
        $tglawal = $this->request->getVar('tglawal') ? $this->request->getVar('tglawal') : '';
        $tglakhir = $this->request->getVar('tglakhir') ? $this->request->getVar('tglakhir') : '';

        $html = view('neraca/neracapdf', $this->laporan($tglawal, $tglakhir));

        $pdf = new TCPDF('P', PDF_UNIT, 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(30, 4, 3);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        $this->response->setContentType('application/pdf');
        $pdf->Output('neraca.pdf', 'I');
    }
}

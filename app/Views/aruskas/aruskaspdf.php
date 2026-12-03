<html>
<head>
<style>
.aturkiri {
    text-align: left;
}
.aturkanan {
    text-align: right;
}
.aturtengah {
    text-align: center;
}
.indent {
    padding-left: 15px;
}
.judul {
    font-size: 20px;
    font-style: italic;
}
</style>
</head>
<body>

<p class="judul">Laporan Arus Kas</p>
Periode : <?= date('d F Y', strtotime($tglawal)) . " s/d " . date('d F Y', strtotime($tglakhir)) ?>
<br />
<br />
<table class="table table-striped table-md">
    <thead class="judul">
        <tr>
            <td class="aturtengah" width="300px">Keterangan</td>
            <td class="aturtengah" width="150px">Jumlah</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td colspan="2"><b>Arus Kas dari Aktivitas Usaha</b></td>
        </tr>
        <tr>
            <td colspan="2">Penerimaan Kas dari Pelanggan</td>
        </tr>
        <?php foreach ($dtpenerimaan as $key => $value) : ?>
        <tr>
            <td class="indent"><?= $value->keterangan ?></td>
            <td class="aturkanan"><?= number_format($value->jumlah, 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td class="indent"><b>Jumlah Penerimaan</b></td>
            <td class="aturkanan"><b><?= number_format($totalpenerimaan, 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td colspan="2">Pengeluaran Kas</td>
        </tr>
        <?php foreach ($dtpengeluaran as $key => $value) : ?>
        <tr>
            <td class="indent"><?= $value->keterangan ?></td>
            <td class="aturkanan"><?= number_format($value->jumlah, 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td class="indent"><b>Jumlah Pengeluaran</b></td>
            <td class="aturkanan"><b><?= number_format($totalpengeluaran, 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td><b>Arus Kas Bersih dari Aktivitas Usaha</b></td>
            <td class="aturkanan"><b><?= number_format($aruskasusaha, 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td colspan="2"><b>Arus Kas dari Aktivitas Investasi</b></td>
        </tr>
        <tr>
            <td class="indent">Setoran Modal Pemilik</td>
            <td class="aturkanan"><?= number_format($setoran, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td class="indent">Prive</td>
            <td class="aturkanan"><?= number_format($prive, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td><b>Arus Kas Bersih dari Aktivitas Investasi</b></td>
            <td class="aturkanan"><b><?= number_format($aruskasinvestasi, 0, ",", ".") ?></b></td>
        </tr>
    </tbody>
    <tfoot class="judul">
        <tr>
            <td>Saldo Akhir Periode</td>
            <td class="aturkanan"><?= number_format($saldoakhir, 0, ",", ".") ?></td>
        </tr>
    </tfoot>
</table>

<br />
<?php
$tgl = date('l, d-m-y');
echo $tgl;
?>
<br />
<br />
Pimpinan AKN <br />
<hr>
</body>
</html>

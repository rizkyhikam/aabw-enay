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
.judul {
    font-size: 20px;
    font-style: italic;
}
</style>
</head>
<body>

<p class="judul">Laporan Laba Rugi</p>
Periode : <?= date('d F Y', strtotime($tglawal)) . " s/d " . date('d F Y', strtotime($tglakhir)) ?>
<br />
<br />
<table class="table table-striped table-md">
    <thead class="judul">
        <tr>
            <td class="aturtengah" width="100px">Kode Akun</td>
            <td class="aturtengah" width="250px">Keterangan</td>
            <td class="aturtengah" width="100px">Jumlah</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td colspan="3"><b>Pendapatan</b></td>
        </tr>
        <?php foreach ($dtpendapatan as $key => $value) : ?>
        <tr>
            <td><?= $value->kode_akun3 ?></td>
            <td><?= $value->nama_akun3 ?></td>
            <td class="aturkanan"><?= number_format($value->saldo, 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="2" class="aturkanan"><b>Total Pendapatan</b></td>
            <td class="aturkanan"><b><?= number_format($totalpendapatan, 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td colspan="3"><b>Beban</b></td>
        </tr>
        <?php foreach ($dtbeban as $key => $value) : ?>
        <tr>
            <td><?= $value->kode_akun3 ?></td>
            <td><?= $value->nama_akun3 ?></td>
            <td class="aturkanan"><?= number_format($value->saldo, 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="2" class="aturkanan"><b>Total Beban</b></td>
            <td class="aturkanan"><b><?= number_format($totalbeban, 0, ",", ".") ?></b></td>
        </tr>
    </tbody>
    <tfoot class="judul">
        <tr>
            <td colspan="2" class="aturkanan">Laba/Rugi</td>
            <td class="aturkanan"><?= number_format($labarugi, 0, ",", ".") ?></td>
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

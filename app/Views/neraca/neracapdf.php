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

<p class="judul">Laporan Neraca</p>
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
            <td colspan="2"><b>Aktiva Lancar</b></td>
        </tr>
        <?php foreach ($dtaktivalancar as $key => $value) : ?>
        <tr>
            <td><?= $value->nama_akun3 ?></td>
            <td class="aturkanan"><?= number_format($value->saldo, 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td><b>Jumlah Aktiva Lancar</b></td>
            <td class="aturkanan"><b><?= number_format($totalaktivalancar, 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td colspan="2"><b>Aktiva Tetap</b></td>
        </tr>
        <?php foreach ($dtaktivatetap as $key => $value) : ?>
        <tr>
            <td><?= $value->nama_akun3 ?></td>
            <td class="aturkanan"><?= number_format($value->saldo, 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td><b>Jumlah Aktiva Tetap</b></td>
            <td class="aturkanan"><b><?= number_format($totalaktivatetap, 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td><b>Jumlah Aktiva</b></td>
            <td class="aturkanan"><b><?= number_format($jumlahaktiva, 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td colspan="2"><b>Kewajiban dan Modal</b></td>
        </tr>
        <?php foreach ($dtkewajiban as $key => $value) : ?>
        <tr>
            <td><?= $value->nama_akun3 ?></td>
            <td class="aturkanan"><?= number_format(abs($value->saldo), 0, ",", ".") ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td><b>Jumlah Kewajiban</b></td>
            <td class="aturkanan"><b><?= number_format(abs($totalkewajiban), 0, ",", ".") ?></b></td>
        </tr>
        <tr>
            <td>Modal Pemilik</td>
            <td class="aturkanan"><?= number_format($modalpemilik, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td><b>Jumlah Kewajiban dan Modal</b></td>
            <td class="aturkanan"><b><?= number_format($jumlahkewajibanmodal, 0, ",", ".") ?></b></td>
        </tr>
    </tbody>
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

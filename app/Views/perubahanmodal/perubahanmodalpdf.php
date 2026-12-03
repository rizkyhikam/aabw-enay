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

<p class="judul">Laporan Perubahan Modal</p>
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
            <td>Modal Awal</td>
            <td class="aturkanan"><?= number_format($modalawal, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td>Laba/Rugi</td>
            <td class="aturkanan"><?= number_format($labarugi, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td>Prive</td>
            <td class="aturkanan"><?= number_format($prive, 0, ",", ".") ?></td>
        </tr>
        <tr>
            <td>Penambahan Modal</td>
            <td class="aturkanan"><?= number_format($penambahanmodal, 0, ",", ".") ?></td>
        </tr>
    </tbody>
    <tfoot class="judul">
        <tr>
            <td>Modal Akhir</td>
            <td class="aturkanan"><?= number_format($modalakhir, 0, ",", ".") ?></td>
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

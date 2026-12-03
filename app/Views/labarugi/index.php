<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Laporan Laba Rugi</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="section">
    <div class="section-header">
        <h1>Laporan Laba Rugi</h1>
    </div>

    <div class="section-body">
        <div class="card-body">
            <form action="<?= site_url('labarugi') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col">
                        <input type="date" class="form-control" name="tglawal" value="<?= $tglawal ?>">
                    </div>
                    <div class="col">
                        <input type="date" class="form-control" name="tglakhir" value="<?= $tglakhir ?>">
                    </div>

                    <div class="col">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-list"></i> Tampilkan</button>
                        <input type="submit" class="btn btn-success" formtarget="_blank" formaction="<?= site_url('labarugi/labarugipdf') ?>" value="Cetak PDF">
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped table-md">
                    <thead class="judul">
                        <tr>
                            <td class="text-center">Kode Akun</td>
                            <td class="text-center">Keterangan</td>
                            <td class="text-center">Jumlah</td>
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
                            <td class="text-right"><?= number_format($value->saldo, 0, ",", ".") ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="2" class="text-right"><b>Total Pendapatan</b></td>
                            <td class="text-right"><b><?= number_format($totalpendapatan, 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td colspan="3"><b>Beban</b></td>
                        </tr>
                        <?php foreach ($dtbeban as $key => $value) : ?>
                        <tr>
                            <td><?= $value->kode_akun3 ?></td>
                            <td><?= $value->nama_akun3 ?></td>
                            <td class="text-right"><?= number_format($value->saldo, 0, ",", ".") ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="2" class="text-right"><b>Total Beban</b></td>
                            <td class="text-right"><b><?= number_format($totalbeban, 0, ",", ".") ?></b></td>
                        </tr>
                    </tbody>
                    <tfoot class="judul">
                        <tr>
                            <td colspan="2" class="text-right">Laba/Rugi</td>
                            <td class="text-right"><?= number_format($labarugi, 0, ",", ".") ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

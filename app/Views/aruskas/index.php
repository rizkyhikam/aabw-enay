<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Laporan Arus Kas</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="section">
    <div class="section-header">
        <h1>Laporan Arus Kas</h1>
    </div>

    <div class="section-body">
        <div class="card-body">
            <form action="<?= site_url('aruskas') ?>" method="POST">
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
                        <input type="submit" class="btn btn-success" formtarget="_blank" formaction="<?= site_url('aruskas/aruskaspdf') ?>" value="Cetak PDF">
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-striped table-md">
                    <thead class="judul">
                        <tr>
                            <td class="text-center">Keterangan</td>
                            <td class="text-center">Jumlah</td>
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
                            <td class="pl-4"><?= $value->keterangan ?></td>
                            <td class="text-right"><?= number_format($value->jumlah, 0, ",", ".") ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td class="pl-4"><b>Jumlah Penerimaan</b></td>
                            <td class="text-right"><b><?= number_format($totalpenerimaan, 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td colspan="2">Pengeluaran Kas</td>
                        </tr>
                        <?php foreach ($dtpengeluaran as $key => $value) : ?>
                        <tr>
                            <td class="pl-4"><?= $value->keterangan ?></td>
                            <td class="text-right"><?= number_format($value->jumlah, 0, ",", ".") ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td class="pl-4"><b>Jumlah Pengeluaran</b></td>
                            <td class="text-right"><b><?= number_format($totalpengeluaran, 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td><b>Arus Kas Bersih dari Aktivitas Usaha</b></td>
                            <td class="text-right"><b><?= number_format($aruskasusaha, 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>Arus Kas dari Aktivitas Investasi</b></td>
                        </tr>
                        <tr>
                            <td class="pl-4">Setoran Modal Pemilik</td>
                            <td class="text-right"><?= number_format($setoran, 0, ",", ".") ?></td>
                        </tr>
                        <tr>
                            <td class="pl-4">Prive</td>
                            <td class="text-right"><?= number_format($prive, 0, ",", ".") ?></td>
                        </tr>
                        <tr>
                            <td><b>Arus Kas Bersih dari Aktivitas Investasi</b></td>
                            <td class="text-right"><b><?= number_format($aruskasinvestasi, 0, ",", ".") ?></b></td>
                        </tr>
                    </tbody>
                    <tfoot class="judul">
                        <tr>
                            <td>Saldo Akhir Periode</td>
                            <td class="text-right"><?= number_format($saldoakhir, 0, ",", ".") ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

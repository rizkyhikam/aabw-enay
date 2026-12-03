<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Laporan Perubahan Modal</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="section">
    <div class="section-header">
        <h1>Laporan Perubahan Modal</h1>
    </div>

    <div class="section-body">
        <div class="card-body">
            <form action="<?= site_url('perubahanmodal') ?>" method="POST">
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
                        <input type="submit" class="btn btn-success" formtarget="_blank" formaction="<?= site_url('perubahanmodal/perubahanmodalpdf') ?>" value="Cetak PDF">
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
                            <td>Modal Awal</td>
                            <td class="text-right"><?= number_format($modalawal, 0, ",", ".") ?></td>
                        </tr>
                        <tr>
                            <td>Laba/Rugi</td>
                            <td class="text-right"><?= number_format($labarugi, 0, ",", ".") ?></td>
                        </tr>
                        <tr>
                            <td>Prive</td>
                            <td class="text-right"><?= number_format($prive, 0, ",", ".") ?></td>
                        </tr>
                        <tr>
                            <td>Penambahan Modal</td>
                            <td class="text-right"><?= number_format($penambahanmodal, 0, ",", ".") ?></td>
                        </tr>
                    </tbody>
                    <tfoot class="judul">
                        <tr>
                            <td>Modal Akhir</td>
                            <td class="text-right"><?= number_format($modalakhir, 0, ",", ".") ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

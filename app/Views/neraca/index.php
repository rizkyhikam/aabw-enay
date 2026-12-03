<?= $this->extend('layout/backend') ?>

<?= $this->section('title') ?>
<title>SIA-IPB &mdash; Laporan Neraca</title>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="section">
    <div class="section-header">
        <h1>Laporan Neraca</h1>
    </div>

    <div class="section-body">
        <div class="card-body">
            <form action="<?= site_url('neraca') ?>" method="POST">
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
                        <input type="submit" class="btn btn-success" formtarget="_blank" formaction="<?= site_url('neraca/neracapdf') ?>" value="Cetak PDF">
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
                            <td colspan="2"><b>Aktiva Lancar</b></td>
                        </tr>
                        <?php foreach ($dtaktivalancar as $key => $value) : ?>
                        <tr>
                            <td><?= $value->nama_akun3 ?></td>
                            <td class="text-right"><?= number_format($value->saldo, 0, ",", ".") ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td><b>Jumlah Aktiva Lancar</b></td>
                            <td class="text-right"><b><?= number_format($totalaktivalancar, 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>Aktiva Tetap</b></td>
                        </tr>
                        <?php foreach ($dtaktivatetap as $key => $value) : ?>
                        <tr>
                            <td><?= $value->nama_akun3 ?></td>
                            <td class="text-right"><?= number_format($value->saldo, 0, ",", ".") ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td><b>Jumlah Aktiva Tetap</b></td>
                            <td class="text-right"><b><?= number_format($totalaktivatetap, 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td><b>Jumlah Aktiva</b></td>
                            <td class="text-right"><b><?= number_format($jumlahaktiva, 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td colspan="2"><b>Kewajiban dan Modal</b></td>
                        </tr>
                        <?php foreach ($dtkewajiban as $key => $value) : ?>
                        <tr>
                            <td><?= $value->nama_akun3 ?></td>
                            <td class="text-right"><?= number_format(abs($value->saldo), 0, ",", ".") ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td><b>Jumlah Kewajiban</b></td>
                            <td class="text-right"><b><?= number_format(abs($totalkewajiban), 0, ",", ".") ?></b></td>
                        </tr>
                        <tr>
                            <td>Modal Pemilik</td>
                            <td class="text-right"><?= number_format($modalpemilik, 0, ",", ".") ?></td>
                        </tr>
                        <tr>
                            <td><b>Jumlah Kewajiban dan Modal</b></td>
                            <td class="text-right"><b><?= number_format($jumlahkewajibanmodal, 0, ",", ".") ?></b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<h1 class="mt-4">Dashboard</h1>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">Total Pelanggan</div>
            <div class="card-footer">
                <h4><?= $totalPelanggan ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">Total Transaksi</div>
            <div class="card-footer">
                <h4><?= $totalTransaksi ?></h4>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">Total Barang</div>
            <div class="card-footer">
                <h4><?= $totalBarang ?></h4>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

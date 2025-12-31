<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
     </head>
  <body>
    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>

    <div class="container mt-4">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <!-- HEADER TRANSAKSI -->
    <h3>Detail Transaksi</h3>
    <table class="table table-bordered w-50">
        <tr>
            <th>ID Transaksi</th>
            <td><?= $transaksi['id']; ?></td>
        </tr>
        <tr>
            <th>Nama Pelanggan</th>
            <td><?= $transaksi['nama']; ?></td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td><?= $transaksi['tanggal']; ?></td>
        </tr>
        <tr>
            <th>Total</th>
            <td>Rp <?= number_format($transaksi['total']); ?></td>
        </tr>
    </table>

    <!-- FORM TAMBAH DETAIL -->
    <h5 class="mt-4">Tambah Detail Transaksi</h5>
    <form action="/detail-transaksi/store" method="post">
        <?= csrf_field(); ?>
        <input type="hidden" name="transaksi_id" value="<?= $transaksi['id']; ?>">

        <div class="row">
            <div class="col-md-4 mb-2">
                <select name="barang_id" class="form-control" required>
                    <option value="">-- Pilih Barang --</option>
                    <?php foreach ($barang as $b): ?>
                        <option value="<?= $b['id']; ?>">
                            <?= $b['nama_barang']; ?> - Rp <?= number_format($b['harga']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required>
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary">Tambah</button>
            </div>
        </div>
    </form>

    <!-- TABEL DETAIL TRANSAKSI -->
    <h5 class="mt-4">Daftar Barang</h5>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Barang</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($detail)): ?>
            <tr>
                <td colspan="6" class="text-center">Belum ada barang</td>
            </tr>
        <?php else: ?>
            <?php $no=1; foreach ($detail as $d): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td>Rp <?= number_format($d['harga']); ?></td>
                <td><?= $d['jumlah']; ?></td>
                <td>Rp <?= number_format($d['subtotal']); ?></td>
                <td>
                    <a href="/detail-transaksi/delete/<?= $d['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Hapus item ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <a href="/transaksi" class="btn btn-secondary">Kembali</a>
    <?= $this->endSection() ?>
</div>

</body>
</html>
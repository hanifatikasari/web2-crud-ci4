<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <div class="container"> 

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <h2 class="my-3">Data Barang</h2>
    <hr>
    <a href="/barang/new" class="btn btn-primary">tambah barang</a>
    <br><br>
    <table class="table table-bordered table-stripped">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Nama Barang</th>
          <th scope="col">Harga</th>
          <th scope="col">Stok</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
          <?php if (!empty($barang)):?>
          <?php $no=1;?>
          <?php foreach($barang as $b) :?>
          <tr>
          <td> <?= $no++ ?> </td>
          <td><?= $b['nama_barang']?></td>
          <td><?= number_format($b['harga'],0,',','.')?></td>
          <td><?=$b['stok']?></td>
          <td>
              <a href="/barang/edit/<?= $b['id']?>" class="btn btn-warning">Edit</a>
              <a href="/barang/hapus/<?= $b['id']?>" class="btn btn-danger" onclick="return confirm('Yakin menghapus <?= esc($b['nama_barang']) ?>?')">hapus</a>
          </td>
          </tr>
          <?php endforeach; ?>
          <?php else: ?>
              <tr>
                  <td colspan="5" class="text-center">belum ada data</td>
              </tr>
          <?php endif; ?>
      </tbody>
   </table>
    <?= $this->endSection() ?>
  </div>
</body>
</html>
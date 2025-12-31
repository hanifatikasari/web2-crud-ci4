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
    <div class="container"> 
   
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    
    <h2 class="my-3">Data Pelanggan</h2>
    <hr>
    <a href="/pelanggan/new" class="btn btn-primary">tambah pelanggan</a>
    <br><br>
    <table class="table table-bordered table-stripped">
      <thead>
        <tr>
          <th scope="col">No</th>
          <th scope="col">Nama Pelanggan</th>
          <th scope="col">Alamat</th>
          <th scope="col">Telepon</th>
          <th scope="col">Aksi</th>
        </tr>
      </thead>
      <tbody>
            <?php if (!empty($pelanggan)):?>
            <?php $no=1;?>
            <?php foreach($pelanggan as $p) :?>
            <tr>
            <td> <?= $no++ ?> </td>
            <td><?= $p['nama']?></td>
            <td><?= $p['alamat']?></td>
            <td><?= $p['telepon']?></td>
            <td>
                <a href="/pelanggan/edit/<?= $p['id']?>" class="btn btn-warning">Edit</a>
                <a href="/pelanggan/hapus/<?= $p['id']?>" class="btn btn-danger" onclick="return confirm('Yakin menghapus <?= esc($p['nama']) ?>?')">hapus</a>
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
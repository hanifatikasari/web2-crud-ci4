<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang</title>
     </head>
  <body>
    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>
    <div class="container mt-3"> 
    <h2 class="mb-3">Edit Barang</h2>
    <hr>
    <form action="/barang/update/<?= $barang['id']?>" method="post">
    <?= csrf_field(); ?>

        <div class="mb-3">
          <label for="">Nama Barang</label>
          <input type="text" name="nama_barang" class="form-control" value="<?= $barang['nama_barang'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Harga</label>
          <input type="number" name="harga" class="form-control" value="<?= $barang['harga'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Stok</label>
          <input type="number" name="stok" class="form-control" value="<?= $barang['stok'] ?>" required>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="/barang" class="btn btn-secondary">kembali</a>
    </form>
    <?= $this->endSection() ?>

     </body>
</html>
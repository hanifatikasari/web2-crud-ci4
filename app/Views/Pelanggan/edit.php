<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pelanggan</title>
   </head>
  <body>
    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>
    
    <div class="container mt-3"> 
    <h2 class="mb-3">Edit Pelanggan</h2>
    <hr>
    <form action="/pelanggan/update/<?= $pelanggan['id']?>" method="post">
    <?= csrf_field(); ?>

        <div class="mb-3">
          <label for="">Nama Pelanggan</label>
          <input type="text" name="nama" class="form-control" value="<?= $pelanggan['nama'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Alamat</label>
          <input type="text" name="alamat" class="form-control" value="<?= $pelanggan['alamat'] ?>" required>
        </div>

         <div class="mb-3">
          <label for="">Telepon</label>
          <input type="number" name="telepon" class="form-control" value="<?= $pelanggan['telepon'] ?>" required>
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="/pelanggan" class="btn btn-secondary">kembali</a>
    </form>
    <?= $this->endSection() ?>

    </body>
</html>
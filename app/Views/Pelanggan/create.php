<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Pelanggan</title>
   </head>
  <body>
    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>
    
    <div class="container mt-3"> 
    <h2 class="mb-3">tambah Pelanggan</h2>
    <hr>
    <form action="/pelanggan/create" method="post">
    <?= csrf_field(); ?>

        <div class="mb-3">
            <label for="">Nama Pelanggan</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

         <div class="mb-3">
            <label for="">Alamat</label>
            <input type="text" name="alamat" class="form-control" required>
        </div>

         <div class="mb-3">
            <label for="">Telepon</label>
            <input type="number" name="telepon" class="form-control" required>
        </div>
        <button class="btn btn-success">simpan</button>
        <a href="/pelanggan" class="btn btn-secondary">kembali</a>
    </form>
    <?= $this->endSection() ?>

     </body>
</html>
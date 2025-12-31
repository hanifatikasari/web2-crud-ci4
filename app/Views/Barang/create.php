<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Barang</title>
    </head>
  <body>
    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>
    
    <div class="container mt-3"> 
    <h2 class="mb-3">tambah Barang</h2>
    <hr>
    <form action="/barang/create" method="post">
    <?= csrf_field(); ?>

        <div class="mb-3">
            <label for="">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>

         <div class="mb-3">
            <label for="">Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

         <div class="mb-3">
            <label for="">Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>
        <button class="btn btn-success">simpan</button>
        <a href="/barang" class="btn btn-secondary">kembali</a>
    </form>
    <?= $this->endSection() ?>

    </body>
</html>
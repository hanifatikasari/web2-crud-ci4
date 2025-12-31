<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Transaksi</title>
    </head>
  <body>
    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>
    
    <div class="container mt-3"> 
    <h2 class="mb-3">tambah Transaksi</h2>
    <hr>
    <form action="/transaksi/create" method="post">
    <?= csrf_field(); ?>

        <div class="mb-3">
            <label for="">ID Pelanggan</label>
            <input type="text" name="pelanggan_id" class="form-control" required>
        </div>

         <div class="mb-3">
            <label for="">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

         <div class="mb-3">
            <label for="">Total</label>
            <input type="number" name="total" class="form-control" required>
        </div>
        <button class="btn btn-success">simpan</button>
        <a href="/transaksi" class="btn btn-secondary">kembali</a>
    </form>
    <?= $this->endSection() ?>

    </body>
</html>
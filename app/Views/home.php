<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ci4</title>
    </head>
  <body>

    <?= $this->extend('layout/template') ?>
    <?= $this->section('content') ?>

    <div class="container mt-3">
      <div class="jumbotron">
        <h1 class="display-4">Selamat Datang di Aplikasi CRUD CI4</h1>
        <p class="lead">Aplikasi sederhana untuk mengelola data Pelanggan, Barang, dan Transaksi menggunakan CodeIgniter 4.</p>
        <hr class="my-4">
        <p>Gunakan navigasi di atas untuk mengakses fitur-fitur aplikasi.</p>
      </div>

    <?= $this->endSection() ?>
    
    </body>
</html>
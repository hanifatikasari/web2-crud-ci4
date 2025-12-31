<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container"> 

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>
  
  <h2 class="my-3">Data Transaksi</h2>
  <hr>
  <a href="/transaksi/new" class="btn btn-primary">tambah transaksi</a>
  <br><br>
  <table class="table table-bordered table-stripped">
    <thead>
      <tr>
        <th scope="col">No</th>
        <th scope="col">ID Pelanggan</th>
        <th scope="col">Tanggal</th>
        <th scope="col">Total</th>
        <th scope="col">Aksi</th>
      </tr>
    </thead>
    <tbody>
          <?php if (!empty($transaksi)):?>
          <?php $no=1;?>
          <?php foreach($transaksi as $t) :?>
          <tr>
          <td> <?= $no++ ?> </td>
          <td><?= $t['pelanggan_id']?></td>
          <td><?= $t['tanggal']?></td>
          <td><?= $t['total']?></td>
          <td>
              <a href="/detail-transaksi/<?= $t['id']?>" class="btn btn-success">detail</a>
              <a href="/transaksi/edit/<?= $t['id']?>" class="btn btn-warning">Edit</a>
              <a href="/transaksi/hapus/<?= $t['id']?>" class="btn btn-danger" onclick="return confirm('Yakin menghapus <?= esc($t['pelanggan_id']) ?>?')">hapus</a>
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
</div>

<?= $this->endSection() ?>
<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="container">
  <h2 class="my-3">Hasil Pencarian: "<?= esc($q) ?>"</h2>

  <?php if (empty($q)): ?>
    <div class="alert alert-info">Masukkan kata kunci untuk mencari.</div>
  <?php else: ?>

    <h4>Barang</h4>
    <?php if (!empty($results['barang'])): ?>
      <div class="list-group mb-3">
        <?php foreach ($results['barang'] as $b): ?>
          <a href="/barang" class="list-group-item list-group-item-action">
            <strong><?= esc($b['nama_barang']) ?></strong>
            <div class="small text-muted">ID: <?= esc($b['id']) ?> — Stok: <?= esc($b['stok']) ?> — Harga: <?= esc($b['harga']) ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="mb-3 text-muted">Tidak ada barang ditemukan.</div>
    <?php endif; ?>

    <h4>Pelanggan</h4>
    <?php if (!empty($results['pelanggan'])): ?>
      <div class="list-group mb-3">
        <?php foreach ($results['pelanggan'] as $p): ?>
          <a href="/pelanggan" class="list-group-item list-group-item-action">
            <strong><?= esc($p['nama']) ?></strong>
            <div class="small text-muted">ID: <?= esc($p['id']) ?> — Telepon: <?= esc($p['telepon']) ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="mb-3 text-muted">Tidak ada pelanggan ditemukan.</div>
    <?php endif; ?>

    <h4>Transaksi</h4>
    <?php if (!empty($results['transaksi'])): ?>
      <div class="list-group mb-3">
        <?php foreach ($results['transaksi'] as $t): ?>
          <a href="/detail-transaksi/<?= esc($t['id']) ?>" class="list-group-item list-group-item-action">
            <strong>ID: <?= esc($t['id']) ?></strong>
            <div class="small text-muted">Pelanggan ID: <?= esc($t['pelanggan_id']) ?> — Tanggal: <?= esc($t['tanggal']) ?> — Total: <?= esc($t['total']) ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="mb-3 text-muted">Tidak ada transaksi ditemukan.</div>
    <?php endif; ?>

  <?php endif; ?>

</div>

<?= $this->endSection() ?>
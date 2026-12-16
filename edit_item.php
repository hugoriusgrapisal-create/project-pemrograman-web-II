<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<h3>Edit Item Nota</h3>
<div class="card mb-3">
    <div class="card-body">
        <p><strong>No Nota:</strong> <?= esc($nota['no_nota']) ?></p>
        <p><strong>Pelanggan:</strong> <?= esc($nota['nama_pelanggan']) ?></p>
        <p><strong>Barang:</strong> <?= esc($barang['nama_barang']) ?> (<?= esc($barang['satuan']) ?>)</p>
        <p><strong>Harga Satuan:</strong> Rp <?= number_format($barang['harga_satuan'], 0, ',', '.') ?></p>
        <p><strong>Stok Tersedia:</strong> <?= $barang['stok'] ?></p>
    </div>
</div>

<form action="<?= base_url('nota/update-item/' . $nota['no_nota'] . '/' . $barang['id_barang']) ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Qty Baru</label>
        <input type="number" name="qty" class="form-control" value="<?= esc($item['qty']) ?>" min="1" max="<?= $barang['stok'] + $item['qty'] ?>" required>
        <small class="text-muted">Maks: <?= $barang['stok'] + $item['qty'] ?> (stok saat ini + qty lama)</small>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('nota/detail/' . $nota['no_nota']) ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->include('template/footer') ?>
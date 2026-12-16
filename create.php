<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<h3>Tambah Toko</h3>
<form action="<?= base_url('toko/store') ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>Nama Toko</label>
        <input type="text" name="nama_toko" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat_toko" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="telpon_toko" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= base_url('toko') ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->include('template/footer') ?>
<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<h3>Edit Toko</h3>
<form action="<?= base_url('toko/update/' . $toko['id_toko']) ?>" method="post">
    <?= csrf_field() ?>
    <div<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<h3>Edit Toko</h3>
<form action="<?= base_url('toko/update/' . $toko['id_toko']) ?>" method="post">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label>ID Toko</label>
        <input type="text" class="form-control" value="<?= esc($toko['id_toko']) ?>" disabled>
    </div>
    <div class="mb-3">
        <label>Nama Toko</label>
        <input type="text" name="nama_toko" class="form-control" value="<?= esc($toko['nama_toko']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat_toko" class="form-control" required><?= esc($toko['alamat_toko']) ?></textarea>
    </div>
    <div class="mb-3">
        <label>Telepon</label>
        <input type="text" name="telpon_toko" class="form-control" value="<?= esc($toko['telpon_toko']) ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('toko') ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->include('template/footer') ?>
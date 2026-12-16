<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<div class="d-flex justify-content-between mb-3">
    <h3>Data Toko</h3>
    <a href="<?= base_url('toko/create') ?>" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr><th>ID</th><th>Nama Toko</th><th>Alamat</th><th>Telepon</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        <?php foreach ($toko as $t): ?>
        <tr>
            <td><?= esc($t['id_toko']) ?></td>
            <td><?= esc($t['nama_toko']) ?></td>
            <td><?= esc($t['alamat_toko']) ?></td>
            <td><?= esc($t['telpon_toko']) ?></td>
            <td>
                <a href="<?= base_url('toko/edit/' . $t['id_toko']) ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="<?= base_url('toko/delete/' . $t['id_toko']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->include('template/footer') ?>
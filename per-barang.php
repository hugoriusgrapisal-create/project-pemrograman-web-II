<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<div class="d-flex justify-content-between mb-3">
    <h3>Laporan per Barang</h3>
    <div>
        <button onclick="window.print()" class="btn btn-info"><i class="bi bi-printer"></i> Cetak</button>
        <a href="<?= base_url('laporan') ?>" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-3">
        <label>Dari Tanggal</label>
        <input type="date" name="tgl_awal" class="form-control" value="<?= esc($tgl_awal) ?>">
    </div>
    <div class="col-md-3">
        <label>Sampai Tanggal</label>
        <input type="date" name="tgl_akhir" class="form-control" value="<?= esc($tgl_akhir) ?>">
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
    </div>
</form>

<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>No</th><th>ID Barang</th><th>Nama Barang</th>
            <th>Satuan</th><th>Total Qty Terjual</th><th>Total Pendapatan</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; $grand = 0; foreach ($data as $b): $grand += $b['total_pendapatan']; ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= esc($b['id_barang']) ?></td>
            <td><?= esc($b['nama_barang']) ?></td>
            <td><?= esc($b['satuan']) ?></td>
            <td><?= $b['total_qty'] ?></td>
            <td>Rp <?= number_format($b['total_pendapatan'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($data)): ?>
        <tr><td colspan="6" class="text-center">Tidak ada penjualan di periode ini</td></tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5" class="text-end">Grand Total Pendapatan</th>
            <th>Rp <?= number_format($grand, 0, ',', '.') ?></th>
        </tr>
    </tfoot>
</table>

<?= $this->include('template/footer') ?>
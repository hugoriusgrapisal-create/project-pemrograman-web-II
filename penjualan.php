<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<div class="d-flex justify-content-between mb-3">
    <h3>Laporan Penjualan</h3>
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

<div class="alert alert-info">
    <strong>Periode:</strong> <?= date('d/m/Y', strtotime($tgl_awal)) ?> s.d. <?= date('d/m/Y', strtotime($tgl_akhir)) ?>
    &nbsp;|&nbsp; <strong>Jumlah Nota:</strong> <?= $total['jml'] ?>
    &nbsp;|&nbsp; <strong>Total Pendapatan:</strong> Rp <?= number_format($total['grand'], 0, ',', '.') ?>
</div>

<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>No</th><th>No Nota</th><th>Tanggal</th><th>Toko</th>
            <th>Pelanggan</th><th>Kasir</th><th>Sub Total</th><th>Diskon</th><th>Total Akhir</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; foreach ($data as $n): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= esc($n['no_nota']) ?></td>
            <td><?= date('d/m/Y', strtotime($n['tanggal'])) ?></td>
            <td><?= esc($n['nama_toko']) ?></td>
            <td><?= esc($n['nama_pelanggan']) ?></td>
            <td><?= esc($n['nama_kasir']) ?></td>
            <td>Rp <?= number_format($n['sub_total'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($n['diskon'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($n['total_akhir'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($data)): ?>
        <tr><td colspan="9" class="text-center">Tidak ada transaksi di periode ini</td></tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="8" class="text-end">Grand Total</th>
            <th>Rp <?= number_format($total['grand'], 0, ',', '.') ?></th>
        </tr>
    </tfoot>
</table>

<?= $this->include('template/footer') ?>
<?= $this->include('template/header') ?>
<?= $this->include('template/sidebar') ?>

<div class="d-flex justify-content-between mb-3">
    <h3>Detail Nota</h3>
    <div>
        <a href="<?= base_url('nota/struk/' . $nota['no_nota']) ?>" target="_blank" class="btn btn-info">
    <i class="bi bi-printer"></i> Cetak Struk
</a>
<button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Cetak Halaman</button>
        <a href="<?= base_url('nota') ?>" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <h5><?= esc($nota['nama_toko']) ?></h5>
                <p><?= esc($nota['alamat_toko']) ?></p>
            </div>
            <div class="col-md-6 text-end">
                <p><strong>No Nota:</strong> <?= esc($nota['no_nota']) ?></p>
                <p><strong>Tanggal:</strong> <?= esc($nota['tanggal']) ?></p>
                <p><strong>Pelanggan:</strong> <?= esc($nota['nama_pelanggan']) ?></p>
                <p><strong>Kasir:</strong> <?= esc($nota['nama_kasir']) ?></p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Nama Barang</th><th>Satuan</th>
                    <th>Harga</th><th>Qty</th><th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; foreach ($detail as $d): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($d['nama_barang']) ?></td>
                    <td><?= esc($d['satuan']) ?></td>
                    <td>Rp <?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
                    <td><?= esc($d['qty']) ?></td>
                    <td>Rp <?= number_format($d['total'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><th colspan="5" class="text-end">Sub Total</th><th>Rp <?= number_format($nota['sub_total'], 0, ',', '.') ?></th></tr>
                <tr><th colspan="5" class="text-end">Diskon</th><th>Rp <?= number_format($nota['diskon'], 0, ',', '.') ?></th></tr>
                <tr><th colspan="5" class="text-end">Total Akhir</th><th>Rp <?= number_format($nota['total_akhir'], 0, ',', '.') ?></th></tr>
            </tfoot>
        </table>
    </div>
</div>

<?= $this->include('template/footer') ?>
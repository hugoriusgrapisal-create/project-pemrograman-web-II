<?= $this->extend('super/layout/master') ?>

<?= $this->section('content') ?>

<div class="page-header-modern">
    <div>
        <h1 class="page-title">Monitoring Global</h1>
        <p class="page-subtitle">Pantau semua transaksi dari seluruh toko secara real-time</p>
    </div>
    <span class="badge bg-danger rounded-pill px-3 py-2">
        <i class="bi bi-circle-fill" style="font-size:0.5rem;"></i> LIVE
    </span>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card-premium">
            <div class="card-premium-header">
                <div>
                    <h5 class="card-premium-title">Transaksi Terbaru</h5>
                    <p class="card-premium-subtitle">50 transaksi terakhir dari semua toko</p>
                </div>
            </div>
            <div class="card-premium-body" style="padding: 0; max-height: 600px; overflow-y: auto;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>No Nota</th>
                            <th>Toko</th>
                            <th>Tanggal</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($nota)): ?>
                            <?php foreach ($nota as $n): ?>
                            <tr>
                                <td><code style="font-size:0.75rem;"><?= esc($n['no_nota']) ?></code></td>
                                <td><span class="badge-soft badge-primary-soft"><?= esc($n['nama_toko']) ?></span></td>
                                <td><small><?= date('d/m/Y', strtotime($n['tanggal'])) ?></small></td>
                                <td class="text-end"><span style="font-weight:700; color:#059669;">Rp <?= number_format($n['total_akhir'], 0, ',', '.') ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; padding:40px; color:#94a3b8;">
                                <i class="bi bi-inbox" style="font-size:2rem;"></i>
                                <p style="margin-top:8px;">Belum ada transaksi</p>
                            </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-premium">
            <div class="card-premium-header">
                <div>
                    <h5 class="card-premium-title">Top Barang Terjual</h5>
                    <p class="card-premium-subtitle">20 terlaris global</p>
                </div>
            </div>
            <div class="card-premium-body" style="padding: 0; max-height: 600px; overflow-y: auto;">
                <?php if (!empty($barangTerjual)): ?>
                    <?php $rank = 1; foreach ($barangTerjual as $b): ?>
                        <div style="display:flex; align-items:center; gap:12px; padding:14px 20px; border-bottom:1px solid #f1f5f9;">
                            <div style="width:32px; height:32px; border-radius:50%; background:<?= $rank <= 3 ? 'linear-gradient(135deg,#fbbf24,#f59e0b)' : '#f1f5f9' ?>; color:<?= $rank <= 3 ? 'white' : '#64748b' ?>; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.82rem; flex-shrink:0;">
                                <?= $rank++ ?>
                            </div>
                            <div style="flex:1; min-width:0;">
                                <div style="font-weight:600; font-size:0.85rem; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= esc($b['nama_barang']) ?></div>
                                <div style="font-size:0.72rem; color:#94a3b8;"><?= esc($b['nama_toko']) ?></div>
                            </div>
                            <div style="text-align:right; flex-shrink:0;">
                                <div style="font-weight:700; font-size:0.85rem; color:#0f172a;"><?= $b['total_qty'] ?>x</div>
                                <div style="font-size:0.7rem; color:#059669;">Rp <?= number_format($b['total_rp'], 0, ',', '.') ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align:center; padding:40px; color:#94a3b8;">
                        <i class="bi bi-inbox" style="font-size:2rem;"></i>
                        <p style="margin-top:8px;">Belum ada penjualan</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
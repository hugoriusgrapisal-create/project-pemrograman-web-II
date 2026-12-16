<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard') ?> — Kasir App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f1f5f9; }
        .navbar-custom { background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); padding: 15px 0; }
        .navbar-brand { font-weight: 800; font-size: 1.3rem; color: white !important; }
        .navbar-brand i { color: #a78bfa; font-size: 1.5rem; margin-right: 8px; }
        .sidebar { background: white; border-radius: 14px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.06); position: sticky; top: 20px; }
        .sidebar .menu-title { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1.2px; color: #94a3b8; font-weight: 600; margin: 20px 0 10px; }
        .sidebar .menu-title:first-child { margin-top: 0; }
        .sidebar a { display: flex; align-items: center; gap: 10px; padding: 11px 14px; color: #475569; text-decoration: none; border-radius: 10px; font-weight: 500; font-size: 0.92rem; transition: all 0.2s; margin-bottom: 2px; }
        .sidebar a:hover { background: #f1f5f9; color: #4f46e5; }
        .sidebar a.active { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; box-shadow: 0 4px 12px rgba(79,70,229,0.3); }
        .sidebar a i { font-size: 1.1rem; width: 22px; }
        .stat-card-premium { border-radius: 16px; padding: 22px; color: white; position: relative; overflow: hidden; box-shadow: 0 8px 24px rgba(0,0,0,0.08); transition: all 0.3s; }
        .stat-card-premium:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,0.12); }
        .stat-card-premium::after { content: ''; position: absolute; top: -40px; right: -40px; width: 140px; height: 140px; background: rgba(255,255,255,0.15); border-radius: 50%; }
        .stat-icon-wrap { width: 48px; height: 48px; border-radius: 12px; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: 14px; position: relative; z-index: 2; }
        .stat-label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; opacity: 0.9; font-weight: 600; margin-bottom: 4px; position: relative; z-index: 2; }
        .stat-value { font-size: 1.9rem; font-weight: 800; line-height: 1; margin-bottom: 10px; letter-spacing: -1px; position: relative; z-index: 2; }
        .card-premium { background: white; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); border: 1px solid #e2e8f0; overflow: hidden; }
        .card-premium-header { padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; }
        .card-premium-title { font-size: 1rem; font-weight: 700; color: #0f172a; margin: 0; }
        .card-premium-subtitle { font-size: 0.78rem; color: #64748b; margin: 2px 0 0; }
        .card-premium-body { padding: 20px 24px; }
        .table-modern { width: 100%; border-collapse: collapse; }
        .table-modern thead th { background: #f8fafc; color: #64748b; font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; padding: 14px 24px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .table-modern tbody td { padding: 16px 24px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-size: 0.88rem; }
        .table-modern tbody tr:hover { background: #f8fafc; }
        .table-modern tbody tr:last-child td { border-bottom: none; }
        .badge-soft { display: inline-flex; align-items: center; gap: 4px; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; }
        .badge-primary-soft { background: #eef2ff; color: #4f46e5; }
        .badge-success-soft { background: #d1fae5; color: #059669; }
        .btn-primary { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); border: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-custom mb-4">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center w-100">
            <a class="navbar-brand" href="<?= base_url('dashboard') ?>">
                <i class="bi bi-shop"></i> Kasir App
                <small class="fw-normal ms-2" style="font-size:0.7rem; opacity:0.8;">
                    <?= esc(session()->get('nama_toko') ?? 'Toko') ?>
                </small>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white small">
                    <i class="bi bi-person-circle"></i>
                    <?= esc(session()->get('nama_user') ?? 'User') ?>
                    <span class="badge bg-light text-dark ms-1" style="font-size:0.65rem;">
                        <?= ucfirst(session()->get('role') ?? 'kasir') ?>
                    </span>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm" onclick="return confirm('Logout?')">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid pb-5">
    <div class="row">

        <div class="col-lg-2 mb-4">
            <div class="sidebar">
                <div class="menu-title">Menu Utama</div>
                <a href="<?= base_url('dashboard') ?>" class="active">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <div class="menu-title">Master Data</div>
                <a href="<?= base_url('toko') ?>"><i class="bi bi-shop-window"></i> Toko</a>
                <a href="<?= base_url('barang') ?>"><i class="bi bi-box-seam"></i> Barang</a>
                <a href="<?= base_url('pelanggan') ?>"><i class="bi bi-people"></i> Pelanggan</a>
                <a href="<?= base_url('kasir') ?>"><i class="bi bi-person-badge"></i> Kasir</a>
                <div class="menu-title">Transaksi</div>
                <a href="<?= base_url('nota') ?>"><i class="bi bi-receipt"></i> Nota / Transaksi</a>
                <a href="<?= base_url('laporan') ?>"><i class="bi bi-graph-up-arrow"></i> Laporan</a>
            </div>
        </div>

        <div class="col-lg-10">

            <div class="d-flex justify-content-between align-items-end mb-3">
                <div>
                    <h2 class="fw-bold mb-1">Dashboard Toko</h2>
                    <p class="text-muted mb-0 small">Ringkasan performa toko Anda</p>
                </div>
                <a href="<?= base_url('nota/create') ?>" class="btn btn-primary btn-sm rounded-pill px-3">
                    <i class="bi bi-plus-circle"></i> Buat Nota
                </a>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card-premium" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="stat-icon-wrap"><i class="bi bi-box-seam"></i></div>
                        <div class="stat-label">Total Barang</div>
                        <div class="stat-value"><?= number_format($total_barang ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card-premium" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="stat-icon-wrap"><i class="bi bi-people"></i></div>
                        <div class="stat-label">Total Pelanggan</div>
                        <div class="stat-value"><?= number_format($total_pelanggan ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card-premium" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <div class="stat-icon-wrap"><i class="bi bi-person-badge"></i></div>
                        <div class="stat-label">Total Kasir</div>
                        <div class="stat-value"><?= number_format($total_kasir ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-card-premium" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <div class="stat-icon-wrap"><i class="bi bi-receipt"></i></div>
                        <div class="stat-label">Total Transaksi</div>
                        <div class="stat-value"><?= number_format($total_nota ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <div class="card-premium mb-4">
                <div class="card-premium-header">
                    <div>
                        <h5 class="card-premium-title">Grafik Penjualan</h5>
                        <p class="card-premium-subtitle">7 hari terakhir</p>
                    </div>
                </div>
                <div class="card-premium-body">
                    <canvas id="salesChart" style="max-height: 280px;"></canvas>
                </div>
            </div>

            <div class="card-premium">
                <div class="card-premium-header">
                    <div>
                        <h5 class="card-premium-title">Nota Terbaru</h5>
                        <p class="card-premium-subtitle">5 transaksi terakhir</p>
                    </div>
                    <a href="<?= base_url('nota') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-premium-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>No Nota</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Kasir</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($nota_terbaru)): ?>
                                    <?php foreach ($nota_terbaru as $n): ?>
                                        <tr>
                                            <td><code style="font-size:0.75rem;"><?= esc($n['no_nota']) ?></code></td>
                                            <td><small><?= date('d/m/Y', strtotime($n['tanggal'])) ?></small></td>
                                            <td><?= esc($n['nama_pelanggan']) ?></td>
                                            <td><span class="badge-soft badge-primary-soft"><?= esc($n['nama_kasir']) ?></span></td>
                                            <td class="text-end fw-semibold" style="color:#059669;">
                                                Rp <?= number_format($n['total_akhir'], 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="text-align:center; padding:40px; color:#94a3b8;">
                                        <i class="bi bi-inbox" style="font-size:2rem;"></i>
                                        <p style="margin-top:8px;">Belum ada transaksi</p>
                                        <a href="<?= base_url('nota/create') ?>" class="btn btn-primary btn-sm mt-2">
                                            <i class="bi bi-plus-circle"></i> Buat Nota Pertama
                                        </a>
                                    </td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const chartLabels = <?= json_encode($chartLabels ?? []) ?>;
const chartData   = <?= json_encode($chartData ?? []) ?>;

const ctx = document.getElementById('salesChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 300);
gradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
gradient.addColorStop(1, 'rgba(99, 102, 241, 0.01)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Pendapatan',
            data: chartData,
            fill: true,
            backgroundColor: gradient,
            borderColor: '#6366f1',
            borderWidth: 3,
            tension: 0.4,
            pointBackgroundColor: '#6366f1',
            pointBorderColor: '#fff',
            pointBorderWidth: 3,
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0f172a', padding: 12, cornerRadius: 10,
                displayColors: false,
                callbacks: { label: (ctx) => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') }
            }
        },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { color: '#94a3b8', callback: (v) => v >= 1000 ? 'Rp ' + (v/1000) + 'rb' : 'Rp ' + v } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
        }
    }
});
</script>

</body>
</html>
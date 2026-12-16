<?= $this->extend('super/layout/master') ?>

<?= $this->section('content') ?>

<div class="page-header-modern">
    <div>
        <h1 class="page-title">Pengaturan</h1>
        <p class="page-subtitle">Kelola pengaturan sistem dan preferensi aplikasi</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-premium">
            <div class="card-premium-header">
                <h5 class="card-premium-title"><i class="bi bi-gear text-primary"></i> Pengaturan Umum</h5>
            </div>
            <div class="card-premium-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Aplikasi</label>
                    <input type="text" class="form-control" value="Kasir App" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Versi</label>
                    <input type="text" class="form-control" value="v1.0" disabled>
                </div>
                <div class="mb-0">
                    <label class="form-label fw-semibold">Zona Waktu</label>
                    <input type="text" class="form-control" value="Asia/Jayapura (WIT)" disabled>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card-premium">
            <div class="card-premium-header">
                <h5 class="card-premium-title"><i class="bi bi-bell text-warning"></i> Notifikasi</h5>
            </div>
            <div class="card-premium-body">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <div class="fw-semibold">Notif Toko Baru</div>
                        <small class="text-muted">Terima notif saat toko baru mendaftar</small>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" checked disabled>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                    <div>
                        <div class="fw-semibold">Notif Transaksi</div>
                        <small class="text-muted">Notif setiap ada transaksi baru</small>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" disabled>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">Email Notif</div>
                        <small class="text-muted">Kirim notif ke email juga</small>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="alert alert-info rounded-3">
            <i class="bi bi-info-circle-fill"></i> <strong>Coming Soon:</strong> Fitur pengaturan lengkap (ganti tema, backup database, integrasi payment) akan hadir di versi berikutnya.
        </div>
    </div>
</div>

<?= $this->endSection() ?>
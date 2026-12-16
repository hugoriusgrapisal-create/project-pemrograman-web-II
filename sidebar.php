<?php
$uri = uri_string();
$nama = session()->get('nama_user') ?? 'User';
$role = session()->get('role') ?? 'kasir';
$initial = strtoupper(substr($nama, 0, 1));
?>
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <i class="bi bi-shop"></i>
        <span>Kasir App</span>
    </div>

    <div class="menu-label">Menu Utama</div>

    <div class="nav-item <?= ($uri == 'dashboard') ? 'active' : '' ?>">
        <a href="<?= base_url('dashboard') ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </div>

    <div class="menu-label">Master Data</div>

    <div class="nav-item <?= (strpos($uri, 'toko') === 0) ? 'active' : '' ?>">
        <a href="<?= base_url('toko') ?>">
            <i class="bi bi-shop-window"></i> Toko
        </a>
    </div>

    <div class="nav-item <?= (strpos($uri, 'barang') === 0) ? 'active' : '' ?>">
        <a href="<?= base_url('barang') ?>">
            <i class="bi bi-box-seam"></i> Barang
        </a>
    </div>

    <div class="nav-item <?= (strpos($uri, 'pelanggan') === 0) ? 'active' : '' ?>">
        <a href="<?= base_url('pelanggan') ?>">
            <i class="bi bi-people"></i> Pelanggan
        </a>
    </div>

    <div class="nav-item <?= (strpos($uri, 'kasir') === 0 && strpos($uri, 'kasir/') !== 0) ? 'active' : '' ?>">
        <a href="<?= base_url('kasir') ?>">
            <i class="bi bi-person-badge"></i> Kasir
        </a>
    </div>

    <div class="menu-label">Transaksi</div>

    <div class="nav-item <?= (strpos($uri, 'nota') === 0) ? 'active' : '' ?>">
        <a href="<?= base_url('nota') ?>">
            <i class="bi bi-receipt"></i> Nota / Transaksi
        </a>
    </div>

    <div class="nav-item <?= (strpos($uri, 'laporan') === 0) ? 'active' : '' ?>">
        <a href="<?= base_url('laporan') ?>">
            <i class="bi bi-graph-up-arrow"></i> Laporan
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?= $initial ?></div>
            <div>
                <div class="fw-semibold small"><?= esc($nama) ?></div>
                <div class="small text-white-50"><?= ucfirst(esc($role)) ?></div>
            </div>
        </div>
        <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm w-100" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</aside>

<main class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h1><?= esc($title ?? 'Dashboard') ?></h1>
                <div class="breadcrumb-text">
                    <i class="bi bi-house-door"></i> Home / <?= esc($title ?? 'Dashboard') ?>
                </div>
            </div>
        </div>
        <div class="d-none d-md-block text-end">
            <div class="text-muted small"><?= date('l, d F Y') ?></div>
            <div class="fw-semibold small"><i class="bi bi-clock"></i> <span id="clock"><?= date('H:i:s') ?></span></div>
        </div>
    </div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masa Kontrak Habis - Kasir App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { min-height: 100vh; display: flex; align-items: center; background: #f8fafc; padding: 20px; }
        .expired-card { max-width: 600px; margin: 0 auto; background: white; border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); overflow: hidden; }
        .expired-header { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; padding: 50px 30px; text-align: center; }
        .expired-header .icon-big { font-size: 5rem; margin-bottom: 15px; animation: pulse 2s infinite; }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .expired-header h1 { font-size: 1.8rem; font-weight: 800; margin: 0; }
        .expired-body { padding: 40px; }
        .info-box { background: #fef2f2; border-left: 4px solid #dc2626; padding: 20px; border-radius: 12px; text-align: left; margin-bottom: 25px; }
        .info-box .label { font-size: 0.78rem; text-transform: uppercase; color: #991b1b; font-weight: 700; letter-spacing: 1px; }
        .info-box .value { font-size: 1.1rem; font-weight: 700; color: #7f1d1d; margin-top: 4px; }
        .contact-box { background: #eff6ff; border-left: 4px solid #2563eb; padding: 20px; border-radius: 12px; text-align: left; margin-bottom: 25px; }
        .contact-box .title { font-weight: 700; color: #1e40af; margin-bottom: 8px; }
        .contact-box .item { font-size: 0.9rem; color: #1e3a8a; margin-bottom: 4px; }
        .btn-logout { background: #e2e8f0; color: #475569; border: none; padding: 12px 30px; border-radius: 50px; font-weight: 600; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-logout:hover { background: #cbd5e1; color: #0f172a; }
        .btn-wa { background: #25d366; color: white; padding: 12px 30px; border-radius: 50px; font-weight: 600; transition: all 0.2s; text-decoration: none; display: inline-block; }
        .btn-wa:hover { background: #1da851; color: white; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(37, 211, 102, 0.3); }
    </style>
</head>
<body>

<div class="container">
    <div class="expired-card">
        <div class="expired-header">
            <div class="icon-big">🔒</div>
            <h1>Masa Kontrak Habis</h1>
        </div>
        <div class="expired-body">
            <p style="font-size: 1.05rem; color: #64748b; margin-bottom: 30px;">
                Akses aplikasi Anda telah <strong>ditangguhkan</strong> karena masa kontrak berakhir.
                Silakan hubungi administrator untuk memperpanjang.
            </p>

            <?php if (!empty($sub)): ?>
            <div class="info-box">
                <div class="label">Paket Terakhir</div>
                <div class="value"><?= strtoupper($sub['paket']) ?></div>
                <div class="label mt-3">Kontrak Berakhir</div>
                <div class="value"><?= date('d F Y', strtotime($sub['tanggal_berakhir'])) ?></div>
                <?php
                    $days = (strtotime(date('Y-m-d')) - strtotime($sub['tanggal_berakhir'])) / 86400;
                    if ($days > 0):
                ?>
                <div class="label mt-3">Terlewat</div>
                <div class="value"><?= (int) $days ?> hari yang lalu</div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="contact-box">
                <div class="title"><i class="bi bi-headset"></i> Hubungi Administrator</div>
                <div class="item"><i class="bi bi-envelope"></i> support@kasirapp.id</div>
                <div class="item"><i class="bi bi-telephone"></i> +62 812-3456-7890</div>
                <div class="item"><i class="bi bi-clock"></i> Senin - Jumat, 09:00 - 17:00 WIT</div>
            </div>

            <div class="d-flex gap-2 justify-content-center flex-wrap">
                <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20ingin%20memperpanjang%20kontrak%20Kasir%20App" target="_blank" class="btn-wa">
                    <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                </a>
                <a href="<?= base_url('logout') ?>" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>

            <p style="margin-top: 25px; font-size: 0.8rem; color: #94a3b8;">
                <i class="bi bi-info-circle"></i> Setelah pembayaran dikonfirmasi, admin akan mengaktifkan kembali akses Anda.
            </p>
        </div>
    </div>
</div>

</body>
</html>
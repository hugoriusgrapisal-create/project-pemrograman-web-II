<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk <?= esc($nota['no_nota']) ?></title>
    <style>
        @page { size: 58mm auto; margin: 2mm; }
        body { font-family: 'Courier New', monospace; font-size: 10px; width: 58mm; margin: 0; padding: 2mm; color: #000; }
        .center { text-align: center; }
        .right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 4px 0; }
        .bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; font-size: 9px; }
        td { padding: 1px 0; vertical-align: top; }
        .small { font-size: 8px; }
        @media print {
            body { width: 58mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="center bold" style="font-size:12px;"><?= esc($nota['nama_toko']) ?></div>
    <div class="center small"><?= esc($nota['alamat_toko']) ?></div>
    <div class="center small">Telp: <?= esc($nota['telpon_toko']) ?></div>
    <div class="line"></div>

    <table>
        <tr><td>No</td><td>:</td><td class="right"><?= esc($nota['no_nota']) ?></td></tr>
        <tr><td>Tgl</td><td>:</td><td class="right"><?= date('d/m/Y', strtotime($nota['tanggal'])) ?></td></tr>
        <tr><td>Kasir</td><td>:</td><td class="right"><?= esc($nota['nama_kasir']) ?></td></tr>
        <tr><td>Plgn</td><td>:</td><td class="right"><?= esc($nota['nama_pelanggan']) ?></td></tr>
    </table>
    <div class="line"></div>

    <table>
        <?php foreach ($detail as $d): ?>
        <tr><td colspan="3"><?= esc($d['nama_barang']) ?></td></tr>
        <tr>
            <td style="width:35%;"><?= $d['qty'] ?> x <?= number_format($d['harga_satuan'], 0, ',', '.') ?></td>
            <td></td>
            <td class="right"><?= number_format($d['total'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div class="line"></div>

    <table>
        <tr><td class="bold">Sub Total</td><td class="right">Rp <?= number_format($nota['sub_total'], 0, ',', '.') ?></td></tr>
        <tr><td>Diskon</td><td class="right">Rp <?= number_format($nota['diskon'], 0, ',', '.') ?></td></tr>
        <tr class="bold"><td>Total</td><td class="right">Rp <?= number_format($nota['total_akhir'], 0, ',', '.') ?></td></tr>
    </table>
    <div class="line"></div>

    <div class="center small" style="margin-top:6px;">Terima Kasih atas Kunjungan Anda</div>
    <div class="center small">Barang yang sudah dibeli tidak dapat dikembalikan</div>

    <div class="center no-print" style="margin-top:10px;">
        <button onclick="window.print()" style="padding:5px 10px; font-size:11px;">Cetak</button>
        <button onclick="window.close()" style="padding:5px 10px; font-size:11px;">Tutup</button>
    </div>

    <script>
        window.onload = function() {
            // auto print saat dibuka (opsional — hapus jika tidak diinginkan)
            // window.print();
        };
    </script>
</body>
</html>
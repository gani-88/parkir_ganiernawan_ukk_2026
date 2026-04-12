<?php $row = $data['transaksi']; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Struk Parkir - <?= $row['plat_nomor']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 80mm; margin: 0; padding: 10px; }
        .header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; }
        .content { margin-top: 10px; font-size: 14px; }
        .row-data { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .footer { text-align: center; border-top: 1px dashed #000; margin-top: 15px; padding-top: 10px; font-size: 12px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h3 style="margin: 0;">PARKIR-PRO</h3>
        <p style="margin: 0; font-size: 12px;">Jl. Raya No. 123, Bandung</p>
    </div>

    <div class="content">
        <div class="row-data"><span>No Transaksi:</span> <span>#<?= $row['id_parkir']; ?></span></div>
        <div class="row-data"><span>Plat Nomor:</span> <strong><?= strtoupper($row['plat_nomor']); ?></strong></div>
        <div class="row-data"><span>Jenis:</span> <span><?= $row['jenis_kendaraan']; ?></span></div>
        <hr style="border: 0; border-top: 1px dashed #000;">
        <div class="row-data"><span>Masuk:</span> <span><?= date('d/m/y H:i', strtotime($row['waktu_masuk'])); ?></span></div>
        <div class="row-data"><span>Keluar:</span> <span><?= date('d/m/y H:i', strtotime($row['waktu_keluar'])); ?></span></div>
        <hr style="border: 0; border-top: 1px dashed #000;">
        <div class="row-data" style="font-weight: bold; font-size: 18px;">
            <span>TOTAL:</span> 
            <span>Rp <?= number_format($row['biaya_total'], 0, ',', '.'); ?></span>
        </div>
    </div>

    <div class="footer">
        <p>Terima Kasih Atas Kunjungannya<br>Simpan Struk Sebagai Bukti</p>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.close()" style="padding: 10px 20px;">Tutup Halaman</button>
    </div>
</body>
</html>                                                                                                         
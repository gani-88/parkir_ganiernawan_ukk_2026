<?php require_once dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container mt-4">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="fw-bold mb-4">Detail Transaksi Parkir</h4>
        
        <?php if($data['parkir']): ?>
        <table class="table">
            <tr>
                <th width="200">Plat Nomor</th>
                <td>: <strong><?= $data['parkir']['plat_nomor']; ?></strong></td>
            </tr>
            <tr>
                <th>Jenis Kendaraan</th>
                <td>: <?= ucfirst($data['parkir']['jenis_kendaraan']); ?></td>
            </tr>
            <tr>
                <th>Waktu Masuk</th>
                <td>: <?= $data['parkir']['waktu_masuk']; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>: <span class="badge bg-success"><?= strtoupper($data['parkir']['status']); ?></span></td>
            </tr>
        </table>
        <?php else: ?>
            <p>Data tidak ditemukan.</p>
        <?php endif; ?>

        <a href="<?= BASE_URL; ?>admin" class="btn btn-secondary rounded-pill px-4">Kembali</a>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>
<?php 
require_once dirname(__DIR__) . '/layout/header.php'; 

// KONEKSI & AMBIL DATA
$conn = mysqli_connect('localhost', 'root', '', 'aplikasi_parkir');

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// --- LOGIKA PENCARIAN ---
$keyword = "";
if (isset($_GET['cari'])) {
    $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
}

// 1. Query JOIN untuk Monitoring Parkir
// Menggunakan id_parkir sesuai dengan struktur database Anda
$queryParkir = "SELECT t.id_parkir, t.waktu_masuk, t.status, k.plat_nomor, k.jenis_kendaraan 
                FROM tb_transaksi t
                JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
                WHERE t.status = 'masuk'";

if (!empty($keyword)) {
    $queryParkir .= " AND k.plat_nomor LIKE '%$keyword%'";
}

$queryParkir .= " ORDER BY t.waktu_masuk DESC";
$resParkir = mysqli_query($conn, $queryParkir);

// 2. Ambil Data Kapasitas dari tb_area_parkir
$queryArea = "SELECT * FROM tb_area_parkir LIMIT 1";
$resArea = mysqli_query($conn, $queryArea);
$area = mysqli_fetch_assoc($resArea);

// 3. Hitung Statistik
$totalAktif = mysqli_num_rows($resParkir);
$kapasitas = $area['kapasitas'] ?? 50;
$countTerisi = mysqli_query($conn, "SELECT COUNT(*) as total FROM tb_transaksi WHERE status = 'masuk'");
$dataTerisi = mysqli_fetch_assoc($countTerisi);
$terisi     = $dataTerisi['total'] ?? 0;
$tersedia   = $kapasitas - $terisi;
?>

<div class="row align-items-center mb-5">
    <div class="col-md-6">
        <h3 class="fw-bold text-dark m-0">Ringkasan Operasional</h3>
        <p class="text-muted small m-0">Monitoring data parkir real-time hari ini.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-end align-items-center">
        <div class="search-wrapper me-3 d-none d-md-block">
            <form action="" method="GET" class="position-relative">
                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" name="cari" class="form-control shadow-sm ps-5 rounded-pill" placeholder="Cari plat nomor..." value="<?= htmlspecialchars($keyword); ?>">
            </form>
        </div>
        <button class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow" data-bs-toggle="modal" data-bs-target="#modalMasuk">
            <i class="fas fa-plus-circle me-2"></i> Kendaraan Masuk
        </button>
    </div>
</div>

<div class="row mb-5">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card p-3 border-0 shadow-sm rounded-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-primary bg-opacity-10 p-3 rounded-3">
                    <i class="fas fa-car text-primary fs-4"></i>
                </div>
                <div class="ms-3">
                    <h4 class="fw-bold mb-0"><?= $totalAktif; ?></h4>
                    <p class="text-muted small mb-0">Kendaraan Aktif</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card p-3 border-0 shadow-sm rounded-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-success bg-opacity-10 p-3 rounded-3">
                    <i class="fas fa-check-circle text-success fs-4"></i>
                </div>
                <div class="ms-3">
                    <h4 class="fw-bold mb-0"><?= $tersedia; ?></h4>
                    <p class="text-muted small mb-0">Slot Tersedia</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card p-3 border-0 shadow-sm rounded-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-warning bg-opacity-10 p-3 rounded-3">
                    <i class="fas fa-history text-warning fs-4"></i>
                </div>
                <div class="ms-3">
                    <h4 class="fw-bold mb-0">12</h4>
                    <p class="text-muted small mb-0">Rata-rata Jam</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card p-3 border-0 shadow-sm rounded-4">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-danger bg-opacity-10 p-3 rounded-3">
                    <i class="fas fa-wallet text-danger fs-4"></i>
                </div>
                <div class="ms-3">
                    <h4 class="fw-bold mb-0">Rp 450k</h4>
                    <p class="text-muted small mb-0">Pendapatan</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold m-0 text-dark">Monitoring Parkir</h5>
                <span class="badge bg-light text-dark border rounded-pill px-3">Live Data</span>
            </div>
            <div class="table-responsive px-4 pb-4">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="border-0">#</th>
                            <th class="border-0">Informasi Kendaraan</th>
                            <th class="border-0">Waktu Masuk</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($resParkir && mysqli_num_rows($resParkir) > 0) :
                            while ($row = mysqli_fetch_assoc($resParkir)) :
                                // id_parkir dipastikan sebagai key utama untuk semua aksi
                                $id_t  = $row['id_parkir'] ?? 0;
                                $plat  = $row['plat_nomor'] ?? '-';
                                $jenis = $row['jenis_kendaraan'] ?? 'motor';
                        ?>
                        <tr>
                            <td class="text-muted small"><?= $no++; ?></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="plat-badge mb-1 text-center" style="max-width: 120px; background: #222; color: #fff; border-radius: 5px; padding: 2px 8px; font-weight: bold; letter-spacing: 1px;">
                                        <?= htmlspecialchars($plat); ?>
                                    </span>
                                    <span class="small text-muted" style="font-size: 10px;">Tipe: <?= ucfirst($jenis); ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="small fw-semibold"><?= date('H:i', strtotime($row['waktu_masuk'])); ?> WIB</span>
                                    <span class="text-muted" style="font-size: 11px;"><?= date('d M Y', strtotime($row['waktu_masuk'])); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2" style="font-size: 11px;">
                                    <i class="fas fa-circle me-1" style="font-size: 8px;"></i> <?= strtoupper($row['status'] ?? 'MASUK'); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="<?= BASE_URL; ?>UserController/detail/<?= $id_t; ?>" class="btn btn-light btn-sm rounded-circle me-1 text-primary shadow-sm">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                                <a href="<?= BASE_URL; ?>UserController/keluar/<?= $id_t; ?>" class="btn btn-light btn-sm rounded-circle text-danger shadow-sm" onclick="return confirm('Proses keluar kendaraan ini?')">
                                    <i class="fas fa-sign-out-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; else : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <p class="text-muted small">Data kendaraan tidak ditemukan.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
            <h6 class="fw-bold mb-4">Kapasitas Area: <?= $area['nama_area'] ?? 'Utama'; ?></h6>
            <?php 
                $persen = ($kapasitas > 0) ? ($terisi / $kapasitas) * 100 : 0;
                $color = ($persen > 80) ? 'bg-danger' : 'bg-primary';
            ?>
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-0"><?= round($persen); ?>%</h2>
                <p class="text-muted small">Area Terisi</p>
            </div>
            <div class="progress mb-4" style="height: 10px; border-radius: 10px;">
                <div class="progress-bar <?= $color; ?> progress-bar-striped progress-bar-animated" style="width: <?= $persen; ?>%"></div>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="small text-muted"><i class="fas fa-th-large me-2"></i>Total Slot</span>
                <span class="small fw-bold"><?= $kapasitas; ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="small text-muted"><i class="fas fa-sign-in-alt me-2 text-danger"></i>Terisi</span>
                <span class="small fw-bold"><?= $terisi; ?></span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="small text-muted"><i class="fas fa-door-open me-2 text-success"></i>Kosong</span>
                <span class="small fw-bold"><?= $tersedia; ?></span>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMasuk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 p-4">
                <h5 class="modal-title fw-bold">Input Kendaraan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= BASE_URL; ?>UserController/tambah" method="POST">
                <div class="modal-body p-4 pt-0">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Nomor Plat Kendaraan</label>
                        <input type="text" name="plat_nomor" class="form-control form-control-lg bg-light border-0" placeholder="Contoh: D 1234 ABC" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" class="form-select form-control-lg bg-light border-0">
                            <option value="motor">Sepeda Motor</option>
                            <option value="mobil">Mobil Penumpang</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Simpan Data</button>
                </div> 
            </form>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>
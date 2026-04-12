<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-print me-2"></i> Rekap Transaksi Parkir</h5>
            </div>
            <div class="card-body">
                <form action="<?= BASE_URL; ?>OwnerController/index" method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Tanggal Mulai</label>
                        <input type="date" name="tgl_mulai" class="form-control" value="<?= $data['tgl_mulai'] ?? date('Y-m-01'); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Tanggal Selesai</label>
                        <input type="date" name="tgl_selesai" class="form-control" value="<?= $data['tgl_selesai'] ?? date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 shadow-sm"><i class="fas fa-search"></i> Filter Data</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">No</th>
                                <th>Plat Nomor</th>
                                <th>Jenis</th>
                                <th>Masuk</th>
                                <th>Keluar</th>
                                <th>Biaya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_pendapatan = 0;
                            $no = 1; 
                            
                            // PERBAIKAN: Pastikeun variabelna sinkron sareng Controller ($data['transaksi'])
                            // Tambihan pengecekan mysqli_num_rows supados langkung aman
                            if (isset($data['transaksi']) && mysqli_num_rows($data['transaksi']) > 0) :
                                while($row = mysqli_fetch_assoc($data['transaksi'])) : 
                                    // Sinkronisasi sareng kolom database 'biaya_total'
                                    $harga = $row['biaya_total'] ?? 0;
                                    $total_pendapatan += $harga;
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <span class="badge bg-secondary px-3 py-2" style="letter-spacing: 1px;">
                                        <?= strtoupper($row['plat_nomor'] ?? '-'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if(strtolower($row['jenis_kendaraan'] ?? '') == 'mobil') : ?>
                                        <i class="fas fa-car text-primary me-1"></i> Mobil
                                    <?php elseif(strtolower($row['jenis_kendaraan'] ?? '') == 'motor') : ?>
                                        <i class="fas fa-motorcycle text-danger me-1"></i> Motor
                                    <?php else : ?>
                                        <i class="fas fa-question-circle text-muted me-1"></i> <?= $row['jenis_kendaraan'] ?? '-'; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small fw-bold text-dark"><?= isset($row['waktu_masuk']) ? date('d/m/y', strtotime($row['waktu_masuk'])) : '-'; ?></div>
                                    <div class="small text-muted"><?= isset($row['waktu_masuk']) ? date('H:i', strtotime($row['waktu_masuk'])) : '-'; ?></div>
                                </td>
                                <td>
                                    <?php if(!empty($row['waktu_keluar'])) : ?>
                                        <div class="small fw-bold text-dark"><?= date('d/m/y', strtotime($row['waktu_keluar'])); ?></div>
                                        <div class="small text-muted"><?= date('H:i', strtotime($row['waktu_keluar'])); ?></div>
                                    <?php else : ?>
                                        <span class="badge bg-warning text-dark">Masih Parkir</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-primary">
                                    Rp <?= number_format($harga, 0, ',', '.'); ?>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            else :
                            ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <div class="py-3">
                                        <i class="fas fa-info-circle fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-0">Teu aya data transaksi dina rentang tanggal ieu.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fs-5">
                                <th colspan="5" class="text-end py-3">Total Pendapatan:</th>
                                <th class="text-success py-3 fw-bold">
                                    Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
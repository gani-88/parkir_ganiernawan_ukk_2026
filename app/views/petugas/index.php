<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="d-flex justify-content-between align-items-center bg-white p-3 shadow-sm rounded">
                <div>
                    <h4 class="mb-0"><i class="fas fa-user-shield text-primary"></i> Panel Petugas</h4>
                    <p class="text-muted small mb-0">Selamat Datang, <strong><?= $_SESSION['nama_lengkap'] ?? 'Dava Petugas'; ?></strong></p>
                </div>
                <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="fas fa-plus-circle"></i> Tambah Kendaraan Masuk
                </button>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="mb-0"><i class="fas fa-desktop me-2"></i> Monitor Kendaraan Parkir</h6>
                    <span class="badge bg-light text-dark">Total Aktif: <?= mysqli_num_rows($data['parkir']); ?></span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th>Plat Nomor</th>
                                    <th>Jenis</th>
                                    <th>Waktu Masuk</th>
                                    <th width="120" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1; 
                                // Memastikan data parkir ada sebelum melakukan looping
                                if (mysqli_num_rows($data['parkir']) > 0) :
                                    while($row = mysqli_fetch_assoc($data['parkir'])) : 
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <span class="badge bg-dark fs-6 px-3 py-2" style="letter-spacing: 1px; font-family: 'Courier New', Courier, monospace;">
                                            <?= strtoupper($row['plat_nomor']); ?>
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
                                        <div class="small text-muted"><i class="far fa-clock"></i> <?= date('H:i', strtotime($row['waktu_masuk'])); ?></div>
                                        <div class="fw-bold"><?= date('d M Y', strtotime($row['waktu_masuk'])); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="<?= BASE_URL; ?>PetugasController/keluar/<?= $row['id_parkir']; ?>" 
                                               class="btn btn-danger btn-sm px-3 shadow-sm" 
                                               onclick="return confirm('Proses kendaraan keluar sekarang?')">
                                               <i class="fas fa-sign-out-alt"></i> Keluar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php 
                                    endwhile; 
                                else : 
                                ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="py-3">
                                                <i class="fas fa-parking fa-4x text-light mb-3"></i>
                                                <p class="text-muted fs-5">Area parkir kosong, tidak ada kendaraan masuk.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Input Kendaraan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL; ?>PetugasController/tambah" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                        <input type="text" name="plat_nomor" class="form-control form-control-lg bg-light border-0" 
                               placeholder="Contoh: B 1234 ABC" required 
                               style="text-transform: uppercase; font-weight: bold; letter-spacing: 1px;">
                        <div class="form-text mt-2 small text-muted text-italic italic">Gunakan format plat nomor yang benar.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" class="form-select form-control-lg bg-light border-0" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Mobil">Mobil</option>
                            <option value="Motor">Motor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4" data
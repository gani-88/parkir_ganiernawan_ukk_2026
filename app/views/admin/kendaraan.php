<div class="row align-items-center mb-5">
    <div class="col-md-6">
        <h3 class="fw-bold text-dark m-0">Data Kendaraan</h3>
        <p class="text-muted small m-0">Daftar seluruh kendaraan yang terdaftar di sistem.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive p-4">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Plat Nomor</th>
                    <th>Jenis Kendaraan</th>
                    <th>Pemilik/Keterangan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($data['kendaraan']) && is_array($data['kendaraan'])) : ?>
                    <?php $i = 1; foreach($data['kendaraan'] as $row) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><span class="plat-badge"><?= htmlspecialchars($row['plat_nomor']); ?></span></td>
                        <td><?= htmlspecialchars($row['jenis_kendaraan']); ?></td>
                        <td><?= htmlspecialchars($row['pemilik'] ?? '-'); ?></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-info text-white rounded-pill px-3 shadow-sm" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEdit" 
                                    onclick='fillEditModal("<?= $row["id_kendaraan"]; ?>", "<?= $row["plat_nomor"]; ?>", "<?= $row["jenis_kendaraan"]; ?>")'>
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                            <p>Data kendaraan tidak ditemukan.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold" id="modalEditLabel">Edit Data Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASE_URL; ?>UserController/updateKendaraan" method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id_kendaraan" id="edit-id">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Plat Nomor</label>
                        <input type="text" name="plat_nomor" id="edit-plat" class="form-control form-control-lg bg-light border-0 rounded-3" placeholder="Contoh: D 1234 ABC" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" id="edit-jenis_kendaraan" class="form-select form-control-lg bg-light border-0 rounded-3">
                            <option value="Mobil">Mobil</option>
                            <option value="Motor">Motor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function fillEditModal(id, plat, jenis) {
    // Pastikan ID element sesuai dengan yang ada di modal
    document.getElementById('edit-id').value = id;
    document.getElementById('edit-plat').value = plat;
    document.getElementById('edit-jenis_kendaraan').value = jenis;
}
</script>
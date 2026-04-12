<div class="row mb-4">
    <div class="col-md-6">
        <h3 class="fw-bold">Transaksi Parkir</h3>
        <p class="text-muted">Kelola kendaraan masuk dan keluar secara real-time.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="table-responsive p-4">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Plat Nomor</th>
                    <th>Waktu Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="plat-badge">D 13 WE</span></td>
                    <td>03:49 WIB</td>
                    <td><span class="badge bg-success">Masuk</span></td>
                    <td>
                        <a href="<?= BASE_URL; ?>UserController/keluar/2" class="btn btn-sm btn-danger rounded-pill px-3">
                            <i class="fas fa-sign-out-alt"></i> Keluar
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
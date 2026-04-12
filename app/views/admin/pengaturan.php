<div class="row mb-4">
    <div class="col-md-6">
        <h3 class="fw-bold">Pengaturan Sistem</h3>
        <p class="text-muted small">Kelola akun admin dan tarif parkir kendaraan.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-money-bill-wave text-primary me-2"></i> Konfigurasi Tarif</h5>
            <form action="<?= BASE_URL; ?>UserController/updateTarif" method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">Tarif Mobil (per jam)</label>
                    <input type="number" name="tarif_mobil" class="form-control rounded-pill" value="5000">
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Tarif Motor (per jam)</label>
                    <input type="number" name="tarif_motor" class="form-control rounded-pill" value="2000">
                </div>
                <button type="submit" class="btn btn-primary rounded-pill w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-lock text-danger me-2"></i> Keamanan Akun</h5>
            <form action="<?= BASE_URL; ?>UserController/updatePassword" method="POST">
                <div class="mb-3">
                    <label class="small fw-bold">Password Baru</label>
                    <input type="password" name="password" class="form-control rounded-pill" placeholder="******">
                </div>
                <button type="submit" class="btn btn-outline-danger rounded-pill w-100">Update Password</button>
            </form>
        </div>
    </div>
</div>
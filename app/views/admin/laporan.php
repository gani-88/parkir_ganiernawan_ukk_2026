<div class="row align-items-center mb-5">
    <div class="col-md-6">
        <h3 class="fw-bold text-dark m-0">Laporan Transaksi</h3>
        <p class="text-muted small m-0">Rekapitulasi pendapatan dan aktivitas parkir.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-end">
        <button class="btn btn-success rounded-pill px-4 shadow" onclick="window.print()">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </button>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
    <form action="" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="small fw-bold text-muted">Tanggal Mulai</label>
            <input type="date" name="tgl_mulai" class="form-control rounded-pill">
        </div>
        <div class="col-md-4">
            <label class="small fw-bold text-muted">Tanggal Selesai</label>
            <input type="date" name="tgl_selesai" class="form-control rounded-pill">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary rounded-pill w-100">Filter Data</button>
        </div>
    </form>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive p-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Plat Nomor</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Durasi</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><span class="plat-badge">D 1234 ABC</span></td>
                    <td>08:00</td>
                    <td>10:00</td>
                    <td>2 Jam</td>
                    <td class="fw-bold text-success">Rp 10.000</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
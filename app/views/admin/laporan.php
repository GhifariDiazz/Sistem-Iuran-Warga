<?php 
// $laporan : array dari model PembayaranModel::getAllTagihan()
?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Laporan Iuran Warga</h2>
        <div>
            <a href="<?= BASEURL ?>/admin/exportLaporan" class="btn btn-primary me-2">Export PDF (server/browser)</a>
            <button onclick="window.print()" class="btn btn-outline-secondary">Print / Save as PDF</button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3 col-12">
            <div class="card shadow dashboard-card p-3">
                <h6>Total Warga</h6>
                <h3 class="fw-bold"><?= $data['total_warga'] ?? 0 ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="card shadow dashboard-card p-3">
                <h6>Pembayaran Masuk</h6>
                <h3 class="fw-bold text-success">Rp <?= number_format($data['total_masuk'] ?? 0, 0, ',', '.') ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="card shadow dashboard-card p-3">
                <h6>Tunggakan</h6>
                <h3 class="fw-bold text-danger">Rp <?= number_format($data['tunggakan'] ?? 0, 0, ',', '.') ?></h3>
            </div>
        </div>
        <div class="col-md-3 col-12">
            <div class="card shadow dashboard-card p-3">
                <h6>Total Transaksi</h6>
                <h3 class="fw-bold"><?= $data['transaksi'] ?? 0 ?></h3>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Riwayat Pembayaran Terbaru</h5>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Warga</th>
                        <th>Jenis Iuran</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['latest'])): $i=1; foreach($data['latest'] as $row): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['jenis'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['tanggal'] ?? '-') ?></td>
                            <td><span class="badge <?= ($row['status'] === 'Lunas' ? 'bg-success' : 'bg-danger') ?>"><?= htmlspecialchars($row['status'] ?? '-') ?></span></td>
                            <td>Rp <?= number_format($row['jumlah'] ?? 0, 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

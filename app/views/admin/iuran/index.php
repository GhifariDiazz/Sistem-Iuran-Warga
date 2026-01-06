
<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Kelola Iuran</h3>
        <a href="<?= BASEURL ?>/admin/tambahIuran" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Iuran
        </a>
    </div>

    <?php if(isset($_SESSION['pesan'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i><?= $_SESSION['pesan'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['pesan']); endif; ?>

    <?php if(isset($_SESSION['pesan_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i><?= $_SESSION['pesan_error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['pesan_error']); endif; ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Iuran</th>
                    <th class="text-end">Jumlah</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach($data['iuran'] as $i): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= $i['nama_iuran'] ?></strong></td>
                    <td class="text-end">
                        <span class="badge bg-info">Rp<?= number_format($i['jumlah'], 0, ',', '.') ?></span>
                    </td>

                    <td>
                        <?php if($i['status'] === 'Aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Nonaktif</span>
                        <?php endif; ?>
                    </td>

                    <td class="text-end">
                        <a href="<?= BASEURL ?>/admin/editIuran/<?= $i['id_iuran'] ?>" class="btn btn-warning btn-sm me-1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <a href="<?= BASEURL ?>/admin/hapusIuran/<?= $i['id_iuran'] ?>"
                           onclick="return confirm('Yakin ingin menghapus iuran ini?')"
                           class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if(empty($data['iuran'])): ?>
    <div class="alert alert-info mt-3 text-center">
        <i class="bi bi-info-circle"></i> Belum ada data iuran. <a href="<?= BASEURL ?>/admin/tambahIuran">Tambah iuran sekarang</a>
    </div>
    <?php endif; ?>

</div>

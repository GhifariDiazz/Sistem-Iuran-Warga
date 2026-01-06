
<div class="card shadow-sm p-4">
    <h3 class="fw-bold mb-3">Data Warga</h3>

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="<?= BASEURL ?>/admin/tagihan" class="btn btn-info">
            <i class="bi bi-receipt me-1"></i> Lihat Tagihan
        </a>
        <a href="<?= BASEURL ?>/admin/tambah" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Warga
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>No Rumah</th>
                    <th>Kepala Keluarga</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; foreach($data['warga'] as $w): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $w['no_rumah'] ?></td>
                    <td><?= $w['nama_kepala_keluarga'] ?></td>

                    <td>
                        <?php if($w['status_aktif'] === 'Aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Nonaktif</span>
                        <?php endif; ?>
                    </td>

                    <td class="text-end">
                        <a href="<?= BASEURL ?>/admin/edit/<?= $w['id_warga'] ?>" class="btn btn-warning btn-sm me-1">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>

                        <a href="<?= BASEURL ?>/admin/hapus/<?= $w['id_warga'] ?>"
                           onclick="return confirm('Yakin ingin menghapus data ini?')"
                           class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

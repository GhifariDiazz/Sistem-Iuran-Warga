
<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Edit Iuran</h3>
        <a href="<?= BASEURL ?>/admin/iuran" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form method="POST" action="<?= BASEURL ?>/admin/updateIuran">

        <input type="hidden" name="id_iuran" value="<?= $data['iuran']['id_iuran'] ?>">

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Iuran <span class="text-danger">*</span></label>
            <input type="text" name="nama_iuran" class="form-control form-control-lg" 
                   value="<?= $data['iuran']['nama_iuran'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Jumlah (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="jumlah" class="form-control form-control-lg" 
                   value="<?= $data['iuran']['jumlah'] ?>" min="1000" step="1000" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select form-select-lg" required>
                <option value="Aktif" <?= $data['iuran']['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= $data['iuran']['status'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>

        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Info:</strong> Mengubah jumlah iuran akan mempengaruhi tagihan yang akan dibuat ke depannya.
        </div>

        <div class="d-grid gap-2 d-sm-flex justify-content-end">
            <a href="<?= BASEURL ?>/admin/iuran" class="btn btn-secondary btn-lg">
                <i class="bi bi-x-circle me-2"></i> Batal
            </a>
            <button type="submit" class="btn btn-warning btn-lg">
                <i class="bi bi-pencil-square me-2"></i> Update
            </button>
        </div>
    </form>

</div>

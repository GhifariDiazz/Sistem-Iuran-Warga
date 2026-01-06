<div class="card shadow-sm p-4">
    <h3 class="fw-bold mb-3">Tambah Warga</h3>

    <form action="<?= BASEURL ?>/admin/simpan" method="POST">

        <div class="mb-3">
            <label>No Rumah</label>
            <input type="text" name="no_rumah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Nama Kepala Keluarga</label>
            <input type="text" name="nama_kepala_keluarga" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status Keaktifan</label>
            <select name="status_aktif" class="form-select" required>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan
        </button>

        <a href="<?= BASEURL ?>/admin/warga" class="btn btn-secondary">Kembali</a>
    </form>
</div>

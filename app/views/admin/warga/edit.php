<form action="<?= BASEURL ?>/admin/update" method="POST" class="card p-4">

    <h4 class="fw-bold mb-3">Edit Data Warga</h4>

    <!-- ID Warga -->
    <input type="hidden" name="id_warga" value="<?= $warga['id_warga'] ?>">

    <!-- No Rumah -->
    <div class="mb-3">
        <label class="form-label">No Rumah</label>
        <input 
            type="text" 
            name="no_rumah" 
            class="form-control" 
            value="<?= $warga['no_rumah'] ?>" 
            required
        >
    </div>

    <!-- Nama Kepala Keluarga -->
    <div class="mb-3">
        <label class="form-label">Nama Kepala Keluarga</label>
        <input 
            type="text" 
            name="nama_kepala_keluarga" 
            class="form-control" 
            value="<?= $warga['nama_kepala_keluarga'] ?>" 
            required
        >
    </div>

    <!-- Status Aktif -->
    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status_aktif" class="form-control" required>
            <option value="Aktif"    <?= $warga['status_aktif'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
            <option value="Nonaktif" <?= $warga['status_aktif'] == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="<?= BASEURL ?>/admin/warga" class="btn btn-secondary">Kembali</a>

</form>

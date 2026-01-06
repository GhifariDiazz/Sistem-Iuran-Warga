
<div class="card shadow-sm p-4">
    <h3 class="fw-bold mb-4">Tambah Iuran Baru</h3>

    <form method="POST" action="<?= BASEURL ?>/admin/simpanIuran">

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Iuran <span class="text-danger">*</span></label>
            <input type="text" name="nama_iuran" class="form-control form-control-lg" 
                   placeholder="Contoh: Keamanan, Sampah, Bulanan, dll" required>
            <small class="text-muted">Masukkan jenis iuran yang akan ditagih ke warga</small>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Jumlah (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="jumlah" class="form-control form-control-lg" 
                   placeholder="Contoh: 50000" min="1000" step="1000" required>
            <small class="text-muted">Masukkan nominal iuran dalam Rupiah</small>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Status</label>
            <select name="status" class="form-select form-select-lg" required>
                <option value="Aktif" selected>Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
            <small class="text-muted">Iuran yang aktif akan digunakan untuk pembuatan tagihan</small>
        </div>

        <div class="d-grid gap-2 d-sm-flex justify-content-end">
            <a href="<?= BASEURL ?>/admin/iuran" class="btn btn-secondary btn-lg">
                <i class="bi bi-x-circle me-2"></i> Batal
            </a>
            <button type="submit" class="btn btn-success btn-lg">
                <i class="bi bi-check-circle me-2"></i> Simpan
            </button>
        </div>
    </form>

</div>

<!-- Daftar Iuran Standar -->
<div class="card mt-4">
    <div class="card-header bg-light">
        <h6 class="mb-0">
            <i class="bi bi-lightbulb me-2"></i> Contoh Jenis Iuran
        </h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-dot text-primary"></i> 
                        <strong>Keamanan</strong> - Biaya keamanan lingkungan/perumahan
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-dot text-primary"></i> 
                        <strong>Sampah</strong> - Biaya pengangkutan sampah
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-dot text-primary"></i> 
                        <strong>Bulanan</strong> - Iuran bulanan umum
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-dot text-primary"></i> 
                        <strong>Air</strong> - Iuran air bersih
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-dot text-primary"></i> 
                        <strong>Listrik</strong> - Iuran listrik bersama
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-dot text-primary"></i> 
                        <strong>Pemeliharaan</strong> - Biaya pemeliharaan fasilitas
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

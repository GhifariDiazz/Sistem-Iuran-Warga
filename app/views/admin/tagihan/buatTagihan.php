
<div class="card shadow-sm p-4">
    <h3 class="fw-bold mb-4">Buat Tagihan Warga</h3>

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

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-otomatis" data-bs-toggle="tab" data-bs-target="#otomatis" type="button">
                <i class="bi bi-lightning me-2"></i> Buat Otomatis
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-manual" data-bs-toggle="tab" data-bs-target="#manual" type="button">
                <i class="bi bi-pencil me-2"></i> Buat Manual
            </button>
        </li>
        <a href="<?= BASEURL ?>/admin/tagihan"
        class="btn btn-info">
        <i class="bi bi-eye"></i> Lihat Tagihan Warga
        </a>

    </ul>

    <div class="tab-content">
        <!-- TAB 1: BUAT OTOMATIS -->
        <div class="tab-pane fade show active" id="otomatis" role="tabpanel">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="bi bi-info-circle me-2"></i> Informasi
                            </h6>
                            <p class="mb-3">
                                Fitur ini akan membuat tagihan otomatis untuk <strong>semua warga aktif</strong> 
                                terhadap <strong>semua iuran aktif</strong> yang belum memiliki tagihan.
                            </p>
                            <div class="alert alert-warning mb-0">
                                <small>
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Tagihan yang sudah ada tidak akan diduplikasi.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <form method="POST" action="<?= BASEURL ?>/admin/simpanTagihan">
                        <input type="hidden" name="pilihan" value="semua_warga">
                        
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg" 
                                            onclick="return confirm('Yakin ingin membuat tagihan otomatis untuk semua warga?')">
                                        <i class="bi bi-lightning me-2"></i> Buat Tagihan Otomatis
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 2: BUAT MANUAL -->
        <div class="tab-pane fade" id="manual" role="tabpanel">
            <form method="POST" action="<?= BASEURL ?>/admin/simpanTagihan">
                <input type="hidden" name="pilihan" value="manual">

                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <label class="form-label fw-bold">Pilih Warga</label>
                        <select class="form-select form-select-lg" name="id_warga" required>
                            <option value="">-- Pilih Warga --</option>
                            <?php foreach($data['warga'] as $w): ?>
                                <option value="<?= $w['id_warga'] ?>">
                                    <?= $w['no_rumah'] ?> - <?= $w['nama_kepala_keluarga'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label fw-bold">Pilih Iuran</label>
                        <select class="form-select form-select-lg" name="id_iuran" required>
                            <option value="">-- Pilih Iuran --</option>
                            <?php foreach($data['iuran'] as $i): ?>
                                <option value="<?= $i['id_iuran'] ?>">
                                    <?= $i['nama_iuran'] ?> - Rp<?= number_format($i['jumlah'], 0, ',', '.') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="d-grid gap-2 d-sm-flex justify-content-end">
                    <a href="<?= BASEURL ?>/admin/tagihan" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-2"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-check-circle me-2"></i> Buat Tagihan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info">
                <h6 class="mb-0 text-white">Total Warga Aktif</h6>
            </div>
            <div class="card-body text-center">
                <h2 class="fw-bold">
                    <?php 
                        $warga_aktif = array_filter($data['warga'], function($w) {
                            return $w['status_aktif'] === 'Aktif';
                        });
                        echo count($warga_aktif);
                    ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success">
                <h6 class="mb-0 text-white">Total Iuran Aktif</h6>
            </div>
            <div class="card-body text-center">
                <h2 class="fw-bold"><?= count($data['iuran']) ?></h2>
            </div>
        </div>
    </div>
</div>


<!-- HERO SECTION -->
<section class="hero-section text-center position-relative overflow-hidden d-flex align-items-center" 
         style="min-height: 70vh;">

    <!-- Background Image -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="
            background-image: url('<?= BASEURL; ?>/img/hero-bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
         ">
    </div>

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark" 
         style="opacity: 0.4; z-index: 1;">
    </div>

    <!-- Content -->
    <div class="container position-relative text-white" style="z-index: 2;">
        <h1 class="display-4 fw-bold mb-3">Kelola Iuran dengan Lebih Cepat</h1>
        <p class="lead mb-4">
            Solusi digital yang cerdas dan transparan untuk manajemen iuran komunitas.
        </p>
        <a href="<?= BASEURL; ?>/auth/register" 
           class="btn btn-warning btn-lg fw-bold text-dark shadow rounded-1 mt-3">
            Mulai Sekarang
        </a>
    </div>
</section>

<!-- FITUR -->
<section class="container my-5 text-center">
    <h2 class="fw-bold mb-4">Fitur Utama</h2>

    <div class="row g-4">

        <!-- Fitur 1 -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 h-100">
                <i class="bi bi-cash-coin text-primary" style="font-size: 40px;"></i>
                <h5 class="fw-bold mt-3">Pembayaran Online</h5>
                <p class="text-muted">
                    Warga dapat membayar iuran kapan saja secara online.
                </p>
            </div>
        </div>

        <!-- Fitur 2 -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 h-100">
                <i class="bi bi-graph-up-arrow text-success" style="font-size: 40px;"></i>
                <h5 class="fw-bold mt-3">Laporan Transparan</h5>
                <p class="text-muted">
                    Pengurus dapat memantau pemasukan dan pengeluaran dengan mudah.
                </p>
            </div>
        </div>

        <!-- Fitur 3 -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 h-100">
                <i class="bi bi-bell-fill text-warning" style="font-size: 40px;"></i>
                <h5 class="fw-bold mt-3">Notifikasi Otomatis</h5>
                <p class="text-muted">
                    Sistem memberikan pengingat iuran langsung kepada warga.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

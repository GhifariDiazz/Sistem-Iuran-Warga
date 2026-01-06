<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Iuran Warga</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Desktop Sidebar */
        .sidebar-desktop {
            width: 260px;
            min-height: 100vh;
            background-color: #343a40;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar-desktop a,
        .offcanvas-body a {
            color: #fff;
            padding: 13px 20px;
            display: block;
            text-decoration: none;
            font-size: 1rem;
        }

        .sidebar-desktop a:hover,
        .offcanvas-body a:hover {
            background-color: #495057;
        }

        /* Content area */
        .content {
            margin-left: 260px;
            padding: 30px;
        }

        /* Mobile adjustments */
        @media (max-width: 768px) {
            .sidebar-desktop {
                display: none;
            }
            .content {
                margin-left: 0;
                padding: 20px;
            }
        }

        .dashboard-card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<!-- MOBILE NAVBAR -->
<nav class="navbar navbar-dark bg-dark d-md-none px-3">
    <button class="btn btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobileAdmin">
        <i class="bi bi-list"></i>
    </button>
    <span class="navbar-brand ms-2">Admin Panel</span>
</nav>

<!-- SIDEBAR MOBILE -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="sidebarMobileAdmin">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu Admin</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <a href="<?= BASEURL ?>/dashboard/admin"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="<?= BASEURL ?>/admin/warga"><i class="bi bi-people me-2"></i> Data Warga</a>
        <a href="<?= BASEURL ?>/admin/iuran"><i class="bi bi-tag me-2"></i>Kelola Iuran</a>
        <a href="<?= BASEURL ?>/admin/buatTagihan"><i class="bi bi-cash-coin me-2"></i>Buat Tagihan</a>
        <a href="<?= BASEURL ?>/admin/laporan"><i class="bi bi-card-checklist me-2"></i> Laporan</a>
        <a href="<?= BASEURL ?>/auth/logout"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </div>
</div>

<!-- SIDEBAR DESKTOP -->
<div class="sidebar-desktop p-3 d-none d-md-block">
    <h4 class="text-white mb-4">Admin Panel</h4>

    <a href="<?= BASEURL ?>/dashboard/admin"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="<?= BASEURL ?>/admin/warga"><i class="bi bi-people me-2"></i> Data Warga</a>
    <a href="<?= BASEURL ?>/admin/iuran"><i class="bi bi-tag me-2"></i> Kelola Iuran</a>
    <a href="<?= BASEURL ?>/admin/buatTagihan"><i class="bi bi-cash-coin me-2"></i> Buat Tagihan</a>
    <a href="<?= BASEURL ?>/admin/laporan"><i class="bi bi-card-checklist me-2"></i> Laporan</a>
    <a href="<?= BASEURL ?>/auth/logout"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>


<!-- CONTENT -->
<div class="content">
    <?php if (isset($content)) {
        echo $content;
    } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

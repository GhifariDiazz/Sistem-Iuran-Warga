<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
        .sidebar-desktop {
            width: 260px;
            min-height: 100vh;
            background-color: #343a40;
            position: fixed;
            left: 0; top: 0;
        }
        .sidebar-desktop a {
            color: #fff; display: block; padding: 12px 20px;
            text-decoration: none; font-size: 1rem;
        }
        .sidebar-desktop a:hover { background-color: #495057; }

        .content { margin-left: 260px; padding: 30px; }

        @media(max-width: 768px) {
            .sidebar-desktop { display: none; }
            .content { margin-left: 0; padding: 20px; }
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
<div class="offcanvas offcanvas-start bg-dark text-white" id="sidebarMobileAdmin">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu Admin</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <a href="<?= BASEURL ?>/dashboard/admin">Dashboard</a>
        <a href="<?= BASEURL ?>/admin/warga">Data Warga</a>
        <a href="<?= BASEURL ?>/admin/tagihan">Buat Tagihan</a>
        <a href="<?= BASEURL ?>/admin/laporan">Laporan</a>
        <a href="<?= BASEURL ?>/auth/logout">Logout</a>
    </div>
</div>

<!-- SIDEBAR DESKTOP -->
<div class="sidebar-desktop p-3 d-none d-md-block">
    <h4 class="text-white mb-4">Admin Panel</h4>
    <a href="<?= BASEURL ?>/dashboard/admin">Dashboard</a>
    <a href="<?= BASEURL ?>/admin/warga">Data Warga</a>
    <a href="<?= BASEURL ?>/admin/pembayaran">Pembayaran</a>
    <a href="<?= BASEURL ?>/admin/laporan">Laporan</a>
    <a href="<?= BASEURL ?>/auth/logout">Logout</a>
</div>
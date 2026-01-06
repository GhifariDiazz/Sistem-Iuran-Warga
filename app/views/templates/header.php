<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman <?= $data['title'] ?></title>
  <link href="<?= BASEURL; ?>/css/bootstrap.css" rel="stylesheet">
</head>
<body>
  
  <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white bg-opacity-90 shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="<?= BASEURL; ?>">
            Sistem Iuran Warga
        </a>

        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex flex-row">
            <?php if (isset($data['user_status']) && $data['user_status'] === 'logged_in') : ?>

                <li class="nav-item me-2">
                    <a class="btn btn-warning text-dark" href="<?= BASEURL; ?>/profile">
                        <i class="bi bi-person-fill"></i> Profil
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-warning text-dark" href="<?= BASEURL; ?>/logout">
                        Logout
                    </a>
                </li>

            <?php else : ?>

                <li class="nav-item me-2">
                    <a class="btn btn-outline-warning text-dark" href="<?= BASEURL; ?>/auth/login">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-warning text-dark" href="<?= BASEURL; ?>/auth/register">
                        <i class="bi bi-person-plus-fill"></i> Register
                    </a>
                </li>

            <?php endif; ?>
        </ul>
    </div>
</nav>

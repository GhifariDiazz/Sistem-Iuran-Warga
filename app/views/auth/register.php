<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >

    <style>
        /* Lebar card untuk layar besar */
        @media (min-width: 992px) {
            .fixed-width-lg {
                width: 350px;
            }
        }
    </style>
</head>

<body class="bg-light position-relative">

<!-- Background menggunakan IMG agar tidak zoom ketika mobile -->
<div class="position-fixed top-0 start-0 w-100 h-100 overflow-hidden">
    <img src="<?= BASEURL; ?>/img/login.jpg"
         class="w-100 h-100"
         style="object-fit: cover; filter: brightness(70%);">
</div>

<!-- Overlay -->
<div class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>

<!-- FORM REGISTER -->
<div class="container d-flex justify-content-center align-items-center"
     style="min-height: 100vh; position: relative; z-index: 10;">

    <div class="row justify-content-center w-100">

        <!-- ukuran card lebih kecil & ideal -->
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">

            <div class="card shadow p-4 rounded-4">

                <h3 class="text-center mb-4">Register</h3>

                <form method="POST" action="/register/save">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input 
                            type="text" 
                            name="nama" 
                            class="form-control" 
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control" 
                            placeholder="Masukkan username"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="Masukkan email"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Daftar
                    </button>

                </form>

                <p class="text-center mt-3">
                    Sudah punya akun? 
                    <a href="<?= BASEURL; ?>/auth/login">Login</a>
                </p>

            </div>

        </div>
    </div>
</div>


    </div>
</div>

</body>
</html>

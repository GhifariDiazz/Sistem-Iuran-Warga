<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"> 

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Hanya berlaku di layar besar ke atas (lg) */
        @media (min-width: 992px) {
            .fixed-width-lg {
                width: 350px; /* Lebar yang Anda inginkan */
            }
        }
    </style>
</head>

<body class="bg-light">
    
    <div class="position-fixed top-0 start-0 w-100 h-100"
     style="
        background-image: url('<?= BASEURL; ?>/img/login.jpg');
        background-size: cover;
        background-position: center;
     ">
    </div>

<!-- Overlay Gelap agar efek blur-ish -->
<div class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="row justify-content-center w-100">
        
        <div class="col-12 col-sm-8 col-md-6 fixed-width-lg">
            <div class="card shadow p-4" style="border-radius: 15px;">

                <h3 class="text-center mb-3">Login</h3>

                <form method="POST" action="<?= BASEURL; ?>/auth/loginAuth">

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
                        <label class="form-label">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Masukkan password" 
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Masuk
                    </button>

                </form>

                <p class="text-center mt-3">
                    Belum punya akun? <a href="<?= BASEURL; ?>/auth/register">Daftar</a>
                </p>

            </div>
        </div>
    </div>
</div>

</body>
</html>
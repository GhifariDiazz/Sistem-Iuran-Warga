<?php

class Auth extends Controller {

    // Halaman Login
    public function login() {
        $this->view('auth/login');
    }

    // Proses Login
    public function loginAuth()
{
    session_start();

    // Tangkap input
    $username = $_POST['username'];
    $password = md5($_POST['password']); // karena DB masih MD5

    // Panggil model
    $userModel = $this->model('UsersModel');
    $user = $userModel->getUserByUsername($username);

    // Cek username
    if (!$user) {
        $_SESSION['error'] = "Username tidak ditemukan!";
        header("Location: " . BASEURL . "/auth/login");
        exit;
    }

    // Cek password (cocokkan MD5)
    if ($password !== $user['password']) {
        $_SESSION['error'] = "Password salah!";
        header("Location: " . BASEURL . "/auth/login");
        exit;
    }

    // SIMPAN SESSION LOGIN
    $_SESSION['login'] = true;
    $_SESSION['user'] = [
        "id"       => $user['id'],
        "username" => $user['username'],
        "role"     => $user['role'],
        "id_warga" => $user['id_warga'] ?? null
    ];

    // REDIRECT BERDASARKAN ROLE 🔥
    if ($user['role'] === 'admin') {
        header("Location: " . BASEURL . "/dashboard/admin");
    } else {
        header("Location: " . BASEURL . "/warga");
    }

    exit;
}


    // Halaman Register
    public function register() {
        $this->view('auth/register');
    }

    // Proses Register
    public function registerSave() {
        // Logika simpan user
    }

    public function logout()
{
    // Hapus session login
    session_destroy();

    // Arahkan kembali ke halaman utama
    header("Location: " . BASEURL . "/");
    exit;
}

}
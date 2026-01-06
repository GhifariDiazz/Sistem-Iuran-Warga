<?php

class Dashboard extends Controller
{
    public function index()
    {
        // Pastikan session aktif
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Jika belum login → tendang ke login
        if (!isset($_SESSION['login'])) {
            header("Location: " . BASEURL . "/auth/login");
            exit;
        }

        // Jika dia admin → redirect ke dashboard admin
        if ($_SESSION['user']['role'] === "admin") {
            header("Location: " . BASEURL . "/dashboard/admin");
            exit;
        }

        // Jika dia warga → redirect ke dashboard warga
        if ($_SESSION['user']['role'] === "warga") {
            header("Location: " . BASEURL . "/warga");
            exit;
        }

        // Tambahan kalau role tidak valid
        echo "Role tidak dikenali.";
    }

    public function admin()
    {
        if (session_status() == PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: " . BASEURL . "/auth/login");
            exit;
        }

        $wargaModel = $this->model('WargaModel');
        $pembayaranModel = $this->model('PembayaranModel');

        $summary = $pembayaranModel->getSummaryAll();

        $data['total_warga'] = $wargaModel->countWarga()['total'] ?? 0;
        $data['total_masuk'] = $summary['total_masuk'] ?? 0;
        $data['tunggakan'] = $summary['tunggakan'] ?? 0;
        $data['transaksi'] = $summary['total_transaksi'] ?? 0;
        $data['latest'] = $pembayaranModel->getLatestPayments(10);

        $content = $this->view('dashboard/admin', $data, true);

        $this->view('layouts/admin', [
            'title' => 'Dashboard Admin',
            'content' => $content
        ]);
    }

    // Endpoint JSON untuk polling data realtime pada dashboard admin
    public function adminData()
    {
        if (session_status() == PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'admin') {
            header('HTTP/1.1 403 Forbidden');
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }

        $pembayaranModel = $this->model('PembayaranModel');
        $summary = $pembayaranModel->getSummaryAll();
        $latest = $pembayaranModel->getLatestPayments(10);

        $out = [
            'total_masuk' => $summary['total_masuk'] ?? 0,
            'tunggakan' => $summary['tunggakan'] ?? 0,
            'transaksi' => $summary['total_transaksi'] ?? 0,
            'latest' => $latest
        ];

        header('Content-Type: application/json');
        echo json_encode($out);
        exit;
    }
}

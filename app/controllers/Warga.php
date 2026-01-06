<?php



class Warga extends Controller
{
    /* ======================================================
     * HELPER
     * ====================================================== */
    private function ensureSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function onlyWarga()
    {
        $this->ensureSession();

        if (!isset($_SESSION['login']) || $_SESSION['user']['role'] !== 'warga') {
            header("Location: " . BASEURL . "/auth/login");
            exit;
        }
    }

    private function getIdWarga()
    {
        return $_SESSION['user']['id_warga'] ?? null;
    }

    /* ======================================================
     * 1. DASHBOARD WARGA
     * ====================================================== */
    public function index()
    {
        $this->onlyWarga();

        $id_warga = $this->getIdWarga();
        if (!$id_warga) {
            header("Location: " . BASEURL . "/auth/login");
            exit;
        }

        $dashboardModel = $this->model('WargaDashboardModel');
        $paymentModel   = $this->model('PaymentModel');
        $wargaModel = $this->model('WargaModel');
        $warga = $wargaModel->getById($id_warga);


        $ringkasan = $dashboardModel->getRingkasanTagihan($id_warga);

        $data = [
            'warga'               => $warga, // 🔥 INI PENTING
            'tagihan'             => $ringkasan['total_hutang'] ?? 0,
            'pembayaran'          => $ringkasan['total_bayar'] ?? 0,
            'total_tagihan'       => $ringkasan['total_tagihan'] ?? 0,
            'status_terakhir'     => $dashboardModel->getStatusTerakhir($id_warga),
            'latest'              => $dashboardModel->getRiwayatTerbaru($id_warga, 10),
            'tagihan_belum_bayar' => $dashboardModel->getTagihanBelumBayar($id_warga),
            'payment_transactions'=> $paymentModel->getWargaTransactions($id_warga),
        ];


        $content = $this->view('dashboard/warga', $data, true);

        $this->view('layouts/warga', [
            'title'   => 'Dashboard Warga',
            'content' => $content
        ]);
    }

    /* ======================================================
     * 2. HALAMAN TAGIHAN WARGA
     * ====================================================== */
    public function tagihan()
    {
        $this->onlyWarga();

        $id_warga = $this->getIdWarga();
        if (!$id_warga) {
            header("Location: " . BASEURL . "/warga");
            exit;
        }

        $pembayaranModel = $this->model('PembayaranModel');
        $detail = $pembayaranModel->getTagihanWarga($id_warga);

        $total_iuran = 0;
        $total_bayar = 0;

        foreach ($detail as $d) {
            $total_iuran += $d['jumlah'];
            $total_bayar += $d['bayar'];
        }

        $data = [
            'title'        => 'Tagihan Saya',
            'detail'       => $detail,
            'total_iuran'  => $total_iuran,
            'total_bayar'  => $total_bayar,
            'hutang'       => $total_iuran - $total_bayar

            
        ];

        $content = $this->view('warga/tagihan', $data, true);

        $this->view('layouts/warga', [
            'title'   => $data['title'],
            'content' => $content
        ]);
    }

    /* ======================================================
     * 3. RIWAYAT PEMBAYARAN WARGA
     * ====================================================== */
    public function riwayat()
    {
        $this->onlyWarga();

        $id_warga = $this->getIdWarga();
        if (!$id_warga) {
            header("Location: " . BASEURL . "/warga");
            exit;
        }

        $dashboardModel = $this->model('WargaDashboardModel');

        $data = [
            'title'   => 'Riwayat Pembayaran',
            'riwayat' => $dashboardModel->getRiwayatTerbaru($id_warga, 100)
        ];

        $content = $this->view('warga/riwayat', $data, true);

        $this->view('layouts/warga', [
            'title'   => $data['title'],
            'content' => $content
        ]);
    }

    /* ======================================================
     * 4. API JSON (Realtime Dashboard)
     * ====================================================== */
    public function data()
    {
        $this->onlyWarga();

        header('Content-Type: application/json');

        $id_warga = $this->getIdWarga();
        if (!$id_warga) {
            http_response_code(400);
            echo json_encode(['error' => 'ID warga tidak ditemukan']);
            exit;
        }

        $dashboardModel = $this->model('WargaDashboardModel');
        $paymentModel   = $this->model('PaymentModel');

        $ringkasan = $dashboardModel->getRingkasanTagihan($id_warga);

        echo json_encode([
            'total_tagihan'       => $ringkasan['total_tagihan'] ?? 0,
            'tagihan'             => $ringkasan['total_hutang'] ?? 0,
            'pembayaran'          => $ringkasan['total_bayar'] ?? 0,
            'status_terakhir'     => $dashboardModel->getStatusTerakhir($id_warga),
            'tagihan_belum_bayar' => $dashboardModel->getTagihanBelumBayar($id_warga),
            'latest'              => $dashboardModel->getRiwayatTerbaru($id_warga, 10),
            'payment_transactions'=> $paymentModel->getWargaTransactions($id_warga)
        ]);
        exit;
    }
}

<?php

class Payment extends Controller
{
    private function ensureSession()
    {
        if (session_status() == PHP_SESSION_NONE) {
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

    /**
     * Create payment & get Snap Token
     */
    public function create()
    {
        $this->onlyWarga();

        $id_warga = $_SESSION['user']['id_warga'] ?? null;
        
        if (!$id_warga) {
            $_SESSION['pesan_error'] = 'Data warga tidak ditemukan';
            header("Location: " . BASEURL . "/warga/tagihan");
            exit;
        }

        // Terima data pembayaran dari POST
        $pembayaran_ids = $_POST['pembayaran_ids'] ?? [];
        $email = $_POST['email'] ?? '';

        if (empty($pembayaran_ids)) {
            $_SESSION['pesan_error'] = 'Pilih minimal satu tagihan untuk dibayar';
            header("Location: " . BASEURL . "/warga/tagihan");
            exit;
        }

        $pembayaranModel = $this->model('PembayaranModel');
        $wargaModel = $this->model('WargaModel');
        $paymentModel = $this->model('PaymentModel');

        // Get warga data
        $warga = $wargaModel->getById($id_warga);
        
        // Get pembayaran details
        $items = [];
        $total_amount = 0;

        $pembayaranModel = $this->model('PembayaranModel');
        
        foreach ($pembayaran_ids as $id) {
            // Use PembayaranModel to get detail
            $detail = $pembayaranModel->getTagihanDetailById($id);
            
            if ($detail && $detail['id_warga'] == $id_warga && $detail['status_pembayaran'] === 'Belum Bayar') {
                $items[] = [
                    'id_pembayaran' => $detail['id_pembayaran'],
                    'id' => $detail['id_pembayaran'],
                    'price' => (int)$detail['jumlah'],
                    'quantity' => 1,
                    'name' => $detail['nama_iuran']
                ];
                $total_amount += $detail['jumlah'];
            }
        }

        if (empty($items)) {
            $_SESSION['pesan_error'] = 'Tagihan tidak valid atau sudah dibayar';
            header("Location: " . BASEURL . "/warga/tagihan");
            exit;
        }

        // Create transaction via Midtrans
        $result = $paymentModel->createTransaction(
            $id_warga,
            $items,
            $total_amount,
            $email ?: $warga['email'] ?? 'customer@example.com',
            $warga['nama_kepala_keluarga'] ?? 'Customer'
        );

        if ($result['success']) {
            $_SESSION['snap_token'] = $result['snap_token'];
            $_SESSION['transaction_id'] = $result['transaction_id'];
            $_SESSION['total_amount'] = $total_amount;

            // Redirect ke payment page
            header("Location: " . BASEURL . "/payment/checkout");
            exit;
        } else {
            $_SESSION['pesan_error'] = $result['message'] ?? 'Gagal membuat transaksi pembayaran';
            header("Location: " . BASEURL . "/warga/tagihan");
            exit;
        }
    }

    /**
     * Checkout page (show Midtrans Snap)
     */
    public function checkout()
    {
        $this->onlyWarga();

        if (!isset($_SESSION['snap_token'])) {
            header("Location: " . BASEURL . "/warga/tagihan");
            exit;
        }

        require_once __DIR__ . '/../../app/config/midtrans.php';

        $data['client_key'] = MIDTRANS_CLIENT_KEY;
        $data['snap_token'] = $_SESSION['snap_token'];
        $data['transaction_id'] = $_SESSION['transaction_id'];
        $data['total_amount'] = $_SESSION['total_amount'];

        $content = $this->view('payment/checkout', $data, true);
        $this->view('layouts/warga', [
            'title' => 'Proses Pembayaran',
            'content' => $content
        ]);
    }

    /**
     * Callback after payment (success)
     */
    public function finish()
    {
        $this->ensureSession();

        if (isset($_SESSION['transaction_id'])) {
            $paymentModel = $this->model('PaymentModel');
            
            // Verify payment status with Midtrans
            $verification = $paymentModel->verifyPaymentStatus($_SESSION['transaction_id']);
            
            if ($verification) {
                $paymentModel->updatePaymentStatus(
                    $_SESSION['transaction_id'],
                    $verification['transaction_status'],
                    $verification
                );
            }

            $_SESSION['pesan'] = 'Pembayaran berhasil! Terima kasih.';
            unset($_SESSION['snap_token']);
            unset($_SESSION['transaction_id']);
            unset($_SESSION['total_amount']);
        }

        header("Location: " . BASEURL . "/warga/tagihan");
        exit;
    }

    /**
     * Callback when payment pending
     */
    public function pending()
    {
        $this->ensureSession();

        $_SESSION['pesan_warning'] = 'Pembayaran sedang diproses. Mohon tunggu...';
        
        if (isset($_SESSION['transaction_id'])) {
            unset($_SESSION['snap_token']);
            unset($_SESSION['transaction_id']);
            unset($_SESSION['total_amount']);
        }

        header("Location: " . BASEURL . "/warga/tagihan");
        exit;
    }

    /**
     * Callback when payment error
     */
    public function error()
    {
        $this->ensureSession();

        $_SESSION['pesan_error'] = 'Pembayaran gagal atau dibatalkan. Silahkan coba lagi.';
        
        if (isset($_SESSION['transaction_id'])) {
            unset($_SESSION['snap_token']);
            unset($_SESSION['transaction_id']);
            unset($_SESSION['total_amount']);
        }

        header("Location: " . BASEURL . "/warga/tagihan");
        exit;
    }

    /**
     * Webhook handler untuk notifikasi Midtrans
     */
    public function webhook()
    {
        // Get raw JSON from request
        $json = file_get_contents("php://input");
        $notif = json_decode($json);

        require_once __DIR__ . '/../../app/config/midtrans.php';

        // Verify signature
        $hashed = hash("sha512", $notif->order_id . $notif->status_code . $notif->gross_amount . MIDTRANS_SERVER_KEY);
        
        if ($hashed === $notif->signature_key) {
            $paymentModel = $this->model('PaymentModel');
            $paymentModel->updatePaymentStatus(
                $notif->order_id,
                $notif->transaction_status,
                (array)$notif
            );
        }

        // Send response to Midtrans
        http_response_code(200);
        echo json_encode(['status' => 'ok']);
    }

    /**
     * History pembayaran
     */
    public function history()
    {
        $this->onlyWarga();

        $id_warga = $_SESSION['user']['id_warga'] ?? null;

        if (!$id_warga) {
            header("Location: " . BASEURL . "/auth/login");
            exit;
        }

        $paymentModel = $this->model('PaymentModel');
        $data['title'] = "Riwayat Pembayaran";
        $data['transactions'] = $paymentModel->getWargaTransactions($id_warga);

        $content = $this->view('payment/history', $data, true);
        $this->view('layouts/warga', [
            'title' => $data['title'],
            'content' => $content
        ]);
    }
}

?>

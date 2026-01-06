<?php

class PaymentModel
{
    private $db;
    private $serverKey;
    private $clientKey;

    public function __construct()
    {
        $this->db = new Database();
        
        // Load Midtrans config
        require_once __DIR__ . '/../../app/config/midtrans.php';
        
        $this->serverKey = MIDTRANS_SERVER_KEY;
        $this->clientKey = MIDTRANS_CLIENT_KEY;
    }

    /**
     * Create transaction di Midtrans dan catat di database
     */
    public function createTransaction($id_warga, $items, $total_amount, $customer_email, $customer_name)
    {
        // Generate transaction ID
        $transaction_id = 'IURAN-' . date('YmdHis') . '-' . $id_warga;
        
        // Prepare Midtrans payload
        $payload = [
            'transaction_details' => [
                'order_id' => $transaction_id,
                'gross_amount' => (int)$total_amount,
            ],
            'customer_details' => [
                'first_name' => $customer_name,
                'email' => $customer_email,
                'phone' => '08123456789', // Bisa diganti dengan data real
            ],
            'item_details' => $items,
            'callbacks' => [
                'finish' => BASEURL . '/payment/finish',
                'error' => BASEURL . '/payment/error',
                'pending' => BASEURL . '/payment/pending',
            ]
        ];

        // Get token dari Midtrans API
        $token = $this->getMidtransToken($payload);
        
        if ($token) {
            // Simpan transaction ke database dengan status 'pending'
            $this->saveTransaction([
                'transaction_id' => $transaction_id,
                'id_warga' => $id_warga,
                'gross_amount' => $total_amount,
                'customer_email' => $customer_email,
                'status' => 'pending',
                'snap_token' => $token,
                'items_json' => json_encode($items)
            ]);
            
            return [
                'success' => true,
                'snap_token' => $token,
                'transaction_id' => $transaction_id
            ];
        }
        
        return [
            'success' => false,
            'message' => 'Gagal membuat transaksi'
        ];
    }

    /**
     * Get Snap Token dari Midtrans
     */
    private function getMidtransToken($payload)
    {
        $url = MIDTRANS_IS_PRODUCTION 
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $auth = base64_encode($this->serverKey . ':');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $this->serverKey . ':');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 201 || $http_code == 200) {
            $response_body = json_decode($response, true);
            return $response_body['token'] ?? null;
        }

        return null;
    }

    /**
     * Simpan transaction ke database
     */
    private function saveTransaction($data)
    {
        $this->db->query("INSERT INTO payment_transactions 
            (transaction_id, id_warga, gross_amount, customer_email, status, snap_token, items_json, created_at) 
            VALUES 
            (:transaction_id, :id_warga, :gross_amount, :customer_email, :status, :snap_token, :items_json, NOW())");

        $this->db->bind(':transaction_id', $data['transaction_id']);
        $this->db->bind(':id_warga', $data['id_warga']);
        $this->db->bind(':gross_amount', $data['gross_amount']);
        $this->db->bind(':customer_email', $data['customer_email']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':snap_token', $data['snap_token']);
        $this->db->bind(':items_json', $data['items_json']);

        return $this->db->execute();
    }

    /**
     * Get transaction dari database
     */
    public function getTransaction($transaction_id)
    {
        $this->db->query("SELECT * FROM payment_transactions WHERE transaction_id = :transaction_id");
        $this->db->bind(':transaction_id', $transaction_id);
        return $this->db->single();
    }

    /**
     * Update payment status setelah callback Midtrans
     */
    public function updatePaymentStatus($transaction_id, $midtrans_status, $midtrans_response)
    {
        $transaction = $this->getTransaction($transaction_id);
        
        if (!$transaction) {
            return false;
        }

        // Map Midtrans status ke aplikasi status
        $app_status = $this->mapMidtransStatus($midtrans_status);

        // Update transaction
        $this->db->query("UPDATE payment_transactions 
            SET status = :status, midtrans_response = :response, updated_at = NOW() 
            WHERE transaction_id = :transaction_id");

        $this->db->bind(':status', $app_status);
        $this->db->bind(':response', json_encode($midtrans_response));
        $this->db->bind(':transaction_id', $transaction_id);

        if ($this->db->execute()) {
            // Jika payment settlement (lunas), update pembayaran table
            if ($app_status === 'settlement') {
                return $this->confirmPayment($transaction);
            }
            return true;
        }

        return false;
    }

    /**
     * Confirm payment & update pembayaran table
     */
    private function confirmPayment($transaction)
    {
        $items = json_decode($transaction['items_json'], true);
        
        // Update pembayaran status untuk setiap item yang dibayar
        foreach ($items as $item) {
            $this->db->query("UPDATE pembayaran 
                SET status = 'Lunas', tanggal = NOW() 
                WHERE id_pembayaran = :id_pembayaran");
            
            $this->db->bind(':id_pembayaran', $item['id_pembayaran']);
            $this->db->execute();
        }

        return true;
    }

    /**
     * Map Midtrans status to app status
     */
    private function mapMidtransStatus($midtrans_status)
    {
        $statusMap = [
            'capture' => 'settlement',
            'settlement' => 'settlement',
            'pending' => 'pending',
            'deny' => 'cancelled',
            'cancel' => 'cancelled',
            'expire' => 'expired',
            'failure' => 'failed',
        ];

        return $statusMap[$midtrans_status] ?? 'unknown';
    }

    /**
     * Verify payment status dengan Midtrans API
     */
    public function verifyPaymentStatus($transaction_id)
    {
        $url = MIDTRANS_IS_PRODUCTION
            ? 'https://app.midtrans.com/snap/v1/transactions/' . $transaction_id . '/status'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions/' . $transaction_id . '/status';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, $this->serverKey . ':');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code == 200) {
            return json_decode($response, true);
        }

        return null;
    }

    /**
     * Get all transactions for a warga
     */
    public function getWargaTransactions($id_warga)
    {
        $this->db->query("SELECT * FROM payment_transactions 
            WHERE id_warga = :id_warga 
            ORDER BY created_at DESC");

        $this->db->bind(':id_warga', $id_warga);
        return $this->db->resultSet();
    }
}

?>

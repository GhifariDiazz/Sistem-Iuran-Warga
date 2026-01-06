<?php

class WargaDashboardModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Ambil ringkasan tagihan warga
    public function getRingkasanTagihan($id_warga)
    {
        $this->db->query("
            SELECT 
                COALESCE(SUM(CASE WHEN p.status='Belum Bayar' THEN p.jumlah ELSE 0 END), 0) AS total_hutang,
                COALESCE(SUM(CASE WHEN p.status='Lunas' THEN p.jumlah ELSE 0 END), 0) AS total_bayar,
                COALESCE(SUM(p.jumlah), 0) AS total_tagihan
            FROM pembayaran p
            WHERE p.id_warga = :id_warga
        ");
        $this->db->bind(':id_warga', $id_warga);
        return $this->db->single();
    }

    // Ambil status pembayaran terakhir
    public function getStatusTerakhir($id_warga)
    {
        $this->db->query("
            SELECT p.status
            FROM pembayaran p
            WHERE p.id_warga = :id_warga
            ORDER BY p.tanggal DESC
            LIMIT 1
        ");
        $this->db->bind(':id_warga', $id_warga);
        $result = $this->db->single();
        return $result ? $result['status'] : 'Belum Ada';
    }

    // Ambil daftar tagihan belum bayar
    public function getTagihanBelumBayar($id_warga)
    {
        $this->db->query("
            SELECT 
                p.id_pembayaran,
                i.nama_iuran,
                p.jumlah,
                p.status,
                p.tanggal
            FROM pembayaran p
            JOIN iuran i ON p.id_iuran = i.id_iuran
            WHERE p.id_warga = :id_warga AND p.status = 'Belum Bayar'
            ORDER BY i.nama_iuran
        ");
        $this->db->bind(':id_warga', $id_warga);
        return $this->db->resultSet();
    }

    // Ambil riwayat pembayaran terbaru
    public function getRiwayatTerbaru($id_warga, $limit = 5)
    {
        $this->db->query("
            SELECT 
                i.nama_iuran,
                p.jumlah,
                p.status,
                p.tanggal
            FROM pembayaran p
            JOIN iuran i ON p.id_iuran = i.id_iuran
            WHERE p.id_warga = :id_warga
            ORDER BY p.tanggal DESC
            LIMIT :limit
        ");
        $this->db->bind(':id_warga', $id_warga);
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
?>

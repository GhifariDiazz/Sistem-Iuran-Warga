<?php

class PembayaranModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Total tagihan (semua iuran aktif)
    public function totalTagihan()
    {
        $this->db->query("SELECT SUM(jumlah) AS total FROM iuran WHERE status='Aktif'");
        return $this->db->single();
    }

    // Total pembayaran warga
    public function totalPembayaranWarga($id_warga)
    {
        $this->db->query("
            SELECT SUM(jumlah) AS total 
            FROM pembayaran 
            WHERE id_warga = :id AND status='Lunas'
        ");
        $this->db->bind('id', $id_warga);
        return $this->db->single();
    }

    // Status terakhir
    public function statusTerakhir($id_warga)
    {
        $this->db->query("
            SELECT status 
            FROM pembayaran 
            WHERE id_warga = :id 
            ORDER BY tanggal DESC 
            LIMIT 1
        ");
        $this->db->bind('id', $id_warga);
        return $this->db->single();
    }

    // Riwayat pembayaran
    public function riwayatTerbaru($id_warga)
    {
        $this->db->query("
            SELECT i.nama_iuran, p.tanggal, p.status, p.jumlah
            FROM pembayaran p
            JOIN iuran i ON p.id_iuran = i.id_iuran
            WHERE p.id_warga = :id
            ORDER BY p.tanggal DESC
            LIMIT 5
        ");
        $this->db->bind('id', $id_warga);
        return $this->db->resultSet();
    }

    // Ambil tagihan untuk semua warga dengan perhitungan hutang
    public function getAllTagihan()
    {
        $this->db->query("
            SELECT 
                w.id_warga,
                w.no_rumah,
                w.nama_kepala_keluarga,
                w.status_aktif,
                COALESCE(SUM(CASE WHEN i.status='Aktif' THEN i.jumlah ELSE 0 END), 0) AS total_iuran,
                COALESCE(SUM(CASE WHEN p.status='Lunas' THEN p.jumlah ELSE 0 END), 0) AS total_bayar,
                COALESCE(SUM(CASE WHEN i.status='Aktif' THEN i.jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN p.status='Lunas' THEN p.jumlah ELSE 0 END), 0) AS hutang
            FROM warga w
            LEFT JOIN iuran i ON i.status='Aktif'
            LEFT JOIN pembayaran p ON p.id_warga = w.id_warga AND p.status='Lunas'
            GROUP BY w.id_warga, w.no_rumah, w.nama_kepala_keluarga, w.status_aktif
            ORDER BY w.no_rumah ASC
        ");
        return $this->db->resultSet();
    }

    // Ambil tagihan untuk satu warga
    public function getTagihanWarga($id_warga)
    {
        $this->db->query("
            SELECT 
                w.id_warga,
                w.no_rumah,
                w.nama_kepala_keluarga,
                w.status_aktif,
                i.id_iuran,
                i.nama_iuran,
                i.jumlah,
                p.id_pembayaran,
                COALESCE(p.jumlah, 0) AS bayar,
                CASE 
                    WHEN COALESCE(p.status, '') = 'Lunas' THEN 'Lunas'
                    ELSE 'Belum Bayar'
                END AS status_pembayaran,
                p.tanggal
            FROM warga w
            JOIN iuran i ON i.status='Aktif'
            LEFT JOIN pembayaran p ON p.id_warga = w.id_warga AND p.id_iuran = i.id_iuran
            WHERE w.id_warga = :id_warga
            ORDER BY i.nama_iuran
        ");
        $this->db->bind(':id_warga', $id_warga);
        return $this->db->resultSet();
    }

    // Insert pembayaran baru
    public function insertPembayaran($id_warga, $id_iuran, $jumlah, $status = 'Belum Bayar', $tanggal = null)
    {
        if (is_null($tanggal)) {
            $tanggal = date('Y-m-d');
        }

        $this->db->query("
            INSERT INTO pembayaran(id_warga, id_iuran, jumlah, status, tanggal)
            VALUES(:id_warga, :id_iuran, :jumlah, :status, :tanggal)
        ");

        $this->db->bind(':id_warga', $id_warga);
        $this->db->bind(':id_iuran', $id_iuran);
        $this->db->bind(':jumlah', $jumlah);
        $this->db->bind(':status', $status);
        $this->db->bind(':tanggal', $tanggal);

        return $this->db->execute();
    }

    // Cek apakah tagihan sudah ada untuk warga dan iuran tertentu
    public function cekTagihanSudahAda($id_warga, $id_iuran)
    {
        $this->db->query("
            SELECT id_pembayaran FROM pembayaran 
            WHERE id_warga = :id_warga AND id_iuran = :id_iuran
        ");
        $this->db->bind(':id_warga', $id_warga);
        $this->db->bind(':id_iuran', $id_iuran);
        
        return $this->db->single();
    }

    // Buat tagihan otomatis untuk semua warga untuk semua iuran aktif
    public function buatTagihanOtomatisUntukSemuaWarga()
    {
        // Ambil semua iuran aktif
        $this->db->query("SELECT id_iuran FROM iuran WHERE status='Aktif'");
        $iurans = $this->db->resultSet();

        // Ambil semua warga aktif
        $this->db->query("SELECT id_warga FROM warga WHERE status_aktif='Aktif'");
        $wargas = $this->db->resultSet();

        $count = 0;
        foreach ($wargas as $warga) {
            foreach ($iurans as $iuran) {
                // Cek apakah tagihan sudah ada
                $cek = $this->cekTagihanSudahAda($warga['id_warga'], $iuran['id_iuran']);
                
                if (!$cek) {
                    // Ambil jumlah iuran
                    $this->db->query("SELECT jumlah FROM iuran WHERE id_iuran = :id");
                    $this->db->bind(':id', $iuran['id_iuran']);
                    $iuran_data = $this->db->single();

                    // Insert tagihan baru
                    if ($this->insertPembayaran(
                        $warga['id_warga'], 
                        $iuran['id_iuran'], 
                        $iuran_data['jumlah'], 
                        'Belum Bayar'
                    )) {
                        $count++;
                    }
                }
            }
        }

        return $count;
    }

    // Get detail pembayaran by ID untuk payment gateway
    public function getTagihanDetailById($id_pembayaran)
    {
        $this->db->query("
            SELECT p.id_pembayaran, p.id_warga, p.jumlah, p.status as status_pembayaran,
                   i.nama_iuran, i.id_iuran
            FROM pembayaran p
            JOIN iuran i ON p.id_iuran = i.id_iuran
            WHERE p.id_pembayaran = :id
        ");
        $this->db->bind(':id', $id_pembayaran);
        return $this->db->single();
    }

    // Ambil ringkasan keseluruhan (untuk laporan/dashboard admin)
    public function getSummaryAll()
    {
        $this->db->query("\n            SELECT \n                (SELECT COUNT(*) FROM warga) AS total_warga,\n                COALESCE(SUM(CASE WHEN p.status='Lunas' THEN p.jumlah ELSE 0 END), 0) AS total_masuk,\n                COALESCE(SUM(CASE WHEN p.status!='Lunas' OR p.status IS NULL THEN p.jumlah ELSE 0 END), 0) AS tunggakan,\n                COALESCE(SUM(CASE WHEN p.status='Lunas' THEN 1 ELSE 0 END), 0) AS total_transaksi\n            FROM pembayaran p\n        ");
        return $this->db->single();
    }

    // Ambil riwayat pembayaran terbaru di seluruh warga
    public function getLatestPayments($limit = 10)
    {
        $this->db->query("\n            SELECT w.nama_kepala_keluarga AS nama, i.nama_iuran AS jenis, p.tanggal, p.status, p.jumlah\n            FROM pembayaran p\n            LEFT JOIN warga w ON p.id_warga = w.id_warga\n            LEFT JOIN iuran i ON p.id_iuran = i.id_iuran\n            ORDER BY p.tanggal DESC\n            LIMIT :limit\n        ");
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}

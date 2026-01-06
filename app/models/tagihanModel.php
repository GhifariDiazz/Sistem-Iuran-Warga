<?php
class TagihanModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // 🔹 Ambil data warga (HANYA NO RUMAH)
    public function getWargaById($id_warga)
    {
        $this->db->query("
            SELECT no_rumah 
            FROM warga 
            WHERE id_warga = :id
        ");
        $this->db->bind('id', $id_warga);
        return $this->db->single();
    }

    // 🔹 Ambil tagihan warga
    public function getTagihanByWarga($id_warga)
    {
        $this->db->query("
            SELECT 
                i.nama_iuran,
                i.jumlah,
                IFNULL(p.jumlah, 0) AS bayar
            FROM iuran i
            LEFT JOIN pembayaran p 
                ON i.id_iuran = p.id_iuran 
                AND p.id_warga = :id
        ");
        $this->db->bind('id', $id_warga);
        return $this->db->resultSet();
    }
}

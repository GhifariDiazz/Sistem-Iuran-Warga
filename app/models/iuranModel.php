<?php

class IuranModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Ambil semua iuran
    public function getAllIuran()
    {
        $this->db->query("SELECT * FROM iuran ORDER BY nama_iuran ASC");
        return $this->db->resultSet();
    }

    // Ambil iuran aktif
    public function getIuranAktif()
    {
        $this->db->query("SELECT * FROM iuran WHERE status='Aktif' ORDER BY nama_iuran ASC");
        return $this->db->resultSet();
    }

    // Hitung total iuran aktif per bulan
    public function totalIuranAktif()
    {
        $this->db->query("SELECT SUM(jumlah) AS total FROM iuran WHERE status='Aktif'");
        return $this->db->single();
    }

    // Ambil iuran berdasarkan ID
    public function getById($id)
    {
        $this->db->query("SELECT * FROM iuran WHERE id_iuran = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Tambah iuran
    public function insertIuran($nama_iuran, $jumlah, $status = 'Aktif')
    {
        $this->db->query("
            INSERT INTO iuran(nama_iuran, jumlah, status)
            VALUES(:nama_iuran, :jumlah, :status)
        ");
        $this->db->bind(':nama_iuran', $nama_iuran);
        $this->db->bind(':jumlah', $jumlah);
        $this->db->bind(':status', $status);

        return $this->db->execute();
    }

    // Update iuran
    public function updateIuran($id, $nama_iuran, $jumlah, $status)
    {
        $this->db->query("
            UPDATE iuran SET
                nama_iuran = :nama_iuran,
                jumlah = :jumlah,
                status = :status
            WHERE id_iuran = :id
        ");
        $this->db->bind(':id', $id);
        $this->db->bind(':nama_iuran', $nama_iuran);
        $this->db->bind(':jumlah', $jumlah);
        $this->db->bind(':status', $status);

        return $this->db->execute();
    }

    // Hapus iuran
    public function deleteIuran($id)
    {
        $this->db->query("DELETE FROM iuran WHERE id_iuran = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
?>

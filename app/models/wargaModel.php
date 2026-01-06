<?php

class WargaModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database; // PDO wrapper
    }

    // Ambil semua warga
    public function getAllWarga()
    {
        $this->db->query("SELECT * FROM warga ORDER BY no_rumah ASC");
        return $this->db->resultSet();
    }

    // Tambah data warga
    public function insertWarga($no_rumah, $nama, $status)
    {
        $this->db->query("
            INSERT INTO warga(no_rumah, nama_kepala_keluarga, status_aktif) 
            VALUES(:no_rumah, :nama, :status)
        ");

        $this->db->bind(':no_rumah', $no_rumah);
        $this->db->bind(':nama', $nama);
        $this->db->bind(':status', $status);

        return $this->db->execute();
    }

    // Hitung total warga
    public function countWarga()
    {
        $this->db->query("SELECT COUNT(*) AS total FROM warga");
        return $this->db->single();
    }

    // Ambil satu data berdasarkan ID
    public function getById($id)
    {
        $this->db->query("SELECT * FROM warga WHERE id_warga = :id");
        $this->db->bind(':id', $id);

        return $this->db->single();
    }

    // Update data
    public function updateWarga($id, $no_rumah, $nama, $status)
    {
        $this->db->query("
            UPDATE warga SET 
                no_rumah = :no_rumah,
                nama_kepala_keluarga = :nama,
                status_aktif = :status
            WHERE id_warga = :id
        ");

        $this->db->bind(':no_rumah', $no_rumah);
        $this->db->bind(':nama', $nama);
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }

    // Hapus data
    public function deleteWarga($id)
    {
        $this->db->query("DELETE FROM warga WHERE id_warga = :id");
        $this->db->bind(':id', $id);

        return $this->db->execute();
    }
}

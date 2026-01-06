<?php

class UsersModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Ambil user berdasarkan username (untuk login)
    public function getUserByUsername($username)
    {
        $this->db->query("SELECT * FROM users WHERE username = :username");
        $this->db->bind('username', $username);

        return $this->db->single();
    }

    // Ambil user berdasarkan ID
    public function getUserById($id)
    {
        $this->db->query("SELECT * FROM users WHERE id = :id");
        $this->db->bind('id', $id);

        return $this->db->single();
    }
}

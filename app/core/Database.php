<?php 

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db_name = "db_warga";

    private $dbh; // Database Handler
    private $stmt; // Statement

    public function __construct()
    {
        // Data Source Name
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->db_name;

        $option = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $option);
        } catch(PDOException $e) {
            die($e->getMessage());
        }
    }

    // Fungsi 1: Menyiapkan Query (ini yang dicari method 'query')
    public function query($query)
    {
        $this->stmt = $this->dbh->prepare($query);
    }

    // Fungsi 2: Binding Data (ini yang dicari method 'bind')
    public function bind($param, $value, $type = null)
    {
        if( is_null($type) ) {
            switch( true ) {
                case is_int($value) :
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value) :
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value) :
                    $type = PDO::PARAM_NULL;
                    break;
                default :
                    $type = PDO::PARAM_STR;
            }
        }

        $this->stmt->bindValue($param, $value, $type);
    }

    // Fungsi 3: Eksekusi (ini yang dicari method 'execute')
    public function execute()
    {
        $this->stmt->execute();
    }

    // Fungsi 4: Ambil Banyak Data
    public function resultSet()
    {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fungsi 5: Ambil Satu Data
    public function single()
    {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Fungsi 6: Hitung Baris (ini yang dicari method 'rowCount')
    public function rowCount()
    {
        return $this->stmt->rowCount();
    }
}
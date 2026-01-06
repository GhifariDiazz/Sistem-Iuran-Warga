<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'db_warga';

try {
    $pdo = new PDO('mysql:host=' . $host . ';dbname=' . $db, $user, $pass);
    
    // Check if id_warga column exists
    $stmt = $pdo->query('DESCRIBE users');
    $columns = [];
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $columns[] = $row['Field'];
    }
    
    if(!in_array('id_warga', $columns)) {
        echo "Adding id_warga column...\n";
        $pdo->exec('ALTER TABLE users ADD COLUMN id_warga INT NULL');
        echo "Column added!\n";
    } else {
        echo "id_warga column already exists.\n";
    }
    
    // Insert warga users
    $password = md5('password123');
    
    // Delete existing warga users
    $pdo->exec("DELETE FROM users WHERE role = 'warga'");
    
    // Insert new warga users
    $pdo->exec("INSERT INTO users (username, password, role, id_warga) VALUES ('andri', '$password', 'warga', 2)");
    $pdo->exec("INSERT INTO users (username, password, role, id_warga) VALUES ('udin', '$password', 'warga', 5)");
    $pdo->exec("INSERT INTO users (username, password, role, id_warga) VALUES ('adien', '$password', 'warga', 4)");
    
    echo "Users created!\n\n";
    
    // Show all users
    $stmt = $pdo->query('SELECT * FROM users');
    echo "All users:\n";
    echo "=========================================\n";
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $id_warga = $row['id_warga'] ? 'ID Warga: ' . $row['id_warga'] : 'No Warga';
        echo "Username: " . str_pad($row['username'], 10) . " | Role: " . str_pad($row['role'], 6) . " | " . $id_warga . "\n";
    }
    echo "=========================================\n\n";
    
    echo "LOGIN CREDENTIALS FOR WARGA:\n";
    echo "Username: andri | Password: password123 (ID Warga: 2 - ANDRI - D10/39)\n";
    echo "Username: udin  | Password: password123 (ID Warga: 5 - UDin - D10/1)\n";
    echo "Username: adien | Password: password123 (ID Warga: 4 - Adien - D10/4)\n";
    
} catch(Exception $e) {
    echo 'Error: ' . $e->getMessage();
}

?>

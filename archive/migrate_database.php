<?php
/*
 * MIGRATION SCRIPT
 * Update database dari struktur lama ke struktur baru
 * Jalankan: php migrate_database.php
 */

try {
    $db = new PDO('mysql:host=localhost;dbname=project_warga;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "[1] Dropping old tables...\n";
    $db->exec("DROP TABLE IF EXISTS pembayaran, tagihan");
    
    echo "[2] Creating warga table...\n";
    $db->exec("
        CREATE TABLE IF NOT EXISTS `warga` (
            `id_warga` INT AUTO_INCREMENT PRIMARY KEY,
            `no_rumah` VARCHAR(50) NOT NULL UNIQUE,
            `nama_kepala_keluarga` VARCHAR(100) NOT NULL,
            `status_aktif` ENUM('Aktif', 'Tidak Aktif') DEFAULT 'Aktif',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    echo "[3] Creating iuran table...\n";
    $db->exec("
        CREATE TABLE IF NOT EXISTS `iuran` (
            `id_iuran` INT AUTO_INCREMENT PRIMARY KEY,
            `nama_iuran` VARCHAR(100) NOT NULL,
            `jumlah` DECIMAL(10,2) NOT NULL,
            `status` ENUM('Aktif', 'Tidak Aktif') DEFAULT 'Aktif',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    echo "[4] Creating pembayaran table...\n";
    $db->exec("
        CREATE TABLE IF NOT EXISTS `pembayaran` (
            `id_pembayaran` INT AUTO_INCREMENT PRIMARY KEY,
            `id_warga` INT NOT NULL,
            `id_iuran` INT NOT NULL,
            `jumlah` DECIMAL(10,2) NOT NULL,
            `status` VARCHAR(20) DEFAULT 'Belum Bayar',
            `tanggal` DATETIME,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (`id_warga`) REFERENCES `warga`(`id_warga`) ON DELETE CASCADE,
            FOREIGN KEY (`id_iuran`) REFERENCES `iuran`(`id_iuran`) ON DELETE CASCADE
        )
    ");
    
    echo "[5] Adding id_warga to users table...\n";
        $db->exec("
            ALTER TABLE user 
            ADD COLUMN IF NOT EXISTS id_warga INT DEFAULT NULL
        ");
    
    echo "[6] Creating payment_transactions table...\n";
    $db->exec("
        CREATE TABLE IF NOT EXISTS `payment_transactions` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `transaction_id` VARCHAR(100) NOT NULL UNIQUE,
            `id_warga` INT NOT NULL,
            `gross_amount` DECIMAL(12,2) NOT NULL,
            `status` VARCHAR(50) DEFAULT 'pending',
            `snap_token` TEXT,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (`id_warga`) REFERENCES `warga`(`id_warga`) ON DELETE CASCADE
        )
    ");
    
    echo "[7] Inserting sample data...\n";
    
    // Insert warga
    $wargaData = [
        ['ANDRI', 'D10/39'],
        ['Budi', 'D10/2'],
        ['Citra', 'D10/3'],
        ['Adien', 'D10/4'],
        ['UDin', 'D10/1'],
    ];
    
    foreach ($wargaData as $w) {
        $db->exec("INSERT INTO warga (nama_kepala_keluarga, no_rumah) VALUES ('{$w[0]}', '{$w[1]}')");
    }
    
    // Insert iuran
    $iuranData = [
        ['Iuran Pengelolaan', 100000],
        ['Iuran Keamanan', 50000],
        ['Iuran Kebersihan', 30000],
    ];
    
    foreach ($iuranData as $i) {
        $db->exec("INSERT INTO iuran (nama_iuran, jumlah) VALUES ('{$i[0]}', {$i[1]})");
    }
    
    // Create users with id_warga mapping
    echo "[8] Creating users...\n";
    $password = password_hash('password123', PASSWORD_DEFAULT);
    
    // Admin user
        $db->exec("INSERT INTO user (username, password, role) VALUES ('admin', '$password', 'admin')");
    
    // Warga users
    $wargaUsers = [
        ['andri', 2],
        ['udin', 5],
        ['adien', 4]
    ];
    
    foreach ($wargaUsers as $u) {
        $db->exec("
            INSERT INTO user (username, password, role, id_warga) 
            VALUES ('{$u[0]}', '$password', 'warga', {$u[1]})
        ");
    }
    
    // Insert pembayaran data (some items paid, some not)
    echo "[9] Creating sample pembayaran...\n";
    $db->exec("
        INSERT INTO pembayaran (id_warga, id_iuran, jumlah, status, tanggal) VALUES
        (2, 1, 100000, 'Lunas', '2024-01-15 10:00:00'),
        (2, 2, 50000, 'Lunas', '2024-01-15 10:00:00'),
        (2, 3, 30000, 'Belum Bayar', NULL),
        (5, 1, 100000, 'Lunas', '2024-01-10 09:00:00'),
        (5, 2, 50000, 'Belum Bayar', NULL),
        (5, 3, 30000, 'Belum Bayar', NULL),
        (4, 1, 100000, 'Belum Bayar', NULL),
        (4, 2, 50000, 'Belum Bayar', NULL),
        (4, 3, 30000, 'Lunas', '2024-01-05 08:00:00')
    ");
    
    echo "\n✅ Database migration completed!\n";
    echo "\nTest Credentials:\n";
    echo "Username: admin | Password: password123\n";
    echo "Username: andri | Password: password123\n";
    echo "Username: udin | Password: password123\n";
    echo "Username: adien | Password: password123\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>

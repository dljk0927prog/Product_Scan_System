<?php
declare(strict_types=1);

/**
 * One-time installer: creates database, tables, admin user, and sample products.
 * Open: http://localhost/Product_Scan_System/install.php
 * Delete this file after installation for security.
 */

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbName = 'product_scan_system';

$messages = [];
$ok = true;

try {
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");
    $messages[] = "Database `{$dbName}` is ready.";

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
          id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
          username VARCHAR(50) NOT NULL UNIQUE,
          password_hash VARCHAR(255) NOT NULL,
          display_name VARCHAR(100) NOT NULL DEFAULT '',
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
          id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
          barcode VARCHAR(64) NOT NULL,
          name VARCHAR(200) NOT NULL,
          description TEXT NULL,
          category VARCHAR(100) NOT NULL DEFAULT '',
          price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
          stock INT NOT NULL DEFAULT 0,
          image_url VARCHAR(500) NULL,
          status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          UNIQUE KEY uk_barcode (barcode),
          KEY idx_name (name),
          KEY idx_status (status)
        ) ENGINE=InnoDB
    ");
    $messages[] = 'Tables created.';

    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO users (username, password_hash, display_name)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), display_name = VALUES(display_name)'
    );
    $stmt->execute(['admin', $hash, 'Administrator']);
    $messages[] = 'Admin user ready (admin / admin123).';

    $samples = [
        ['8901030865563', 'Sample Instant Noodles', 'Demo product for barcode scan testing', 'Food', 3.50, 120],
        ['4902102072618', 'Sample Green Tea', 'Bottled green tea - demo item', 'Beverage', 2.80, 80],
        ['8850123456789', 'Sample Snack Pack', 'Crispy snack pack - demo item', 'Snacks', 5.90, 45],
        ['1234567890128', 'Demo Widget A', 'Generic widget for scanner demos', 'Electronics', 29.99, 15],
        ['9780141036144', 'Sample Book', 'Demo ISBN product entry', 'Books', 18.00, 10],
    ];

    $insert = $pdo->prepare(
        'INSERT INTO products (barcode, name, description, category, price, stock, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description)'
    );

    foreach ($samples as $row) {
        $insert->execute([$row[0], $row[1], $row[2], $row[3], $row[4], $row[5], 'active']);
    }
    $messages[] = 'Sample products inserted.';
    $messages[] = 'Installation complete. You can delete install.php now.';
} catch (Throwable $e) {
    $ok = false;
    $messages[] = 'Installation failed: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Install — Product Scan System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-auth">
  <main class="auth-card">
    <h1>Installation</h1>
    <ul class="install-list <?= $ok ? 'ok' : 'err' ?>">
      <?php foreach ($messages as $msg): ?>
        <li><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
      <?php endforeach; ?>
    </ul>
    <?php if ($ok): ?>
      <p class="auth-hint">Next: open the scanner or manage products.</p>
      <div class="auth-actions">
        <a class="btn btn-primary" href="index.php">Open Scanner</a>
        <a class="btn btn-ghost" href="login.php">Admin Login</a>
      </div>
      <?php endif; ?>
  </main>
  <footer class="site-footer-bar">
    <p class="copyright">Copyright &copy; 2026 Desmond Liew. All Rights Reserved.</p>
  </footer>
</body>
</html>

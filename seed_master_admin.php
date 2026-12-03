<?php
/**
 * Seed master admin account if it does not exist.
 * Username: "admin". The password comes from the ADMIN_PASSWORD environment variable.
 */
// These files sit in the web root, so block browser requests.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/db.php';

$plainPassword = (string) db_env('ADMIN_PASSWORD', '');
if (strlen($plainPassword) < 12) {
    fwrite(STDERR, "Set ADMIN_PASSWORD to a private password of at least 12 characters, then run this again.\n");
    exit(1);
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM admins WHERE username = :u');
    $stmt->execute([':u' => 'admin']);
    $exists = (int) $stmt->fetchColumn() > 0;

    if ($exists) {
        echo "Admin user 'admin' already exists.\n";
        exit(0);
    }

    $hash = password_hash($plainPassword, PASSWORD_BCRYPT);
    $insert = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (:u, :p)');
    $insert->execute([':u' => 'admin', ':p' => $hash]);

    echo "Seeded master admin 'admin'.\n";
    exit(0);
} catch (Throwable $e) {
    echo "Failed to seed admin: " . $e->getMessage() . "\n";
    exit(1);
}

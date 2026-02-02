<?php
declare(strict_types=1);

// IMPORTANT: retype password manually (don’t paste)
$host = "localhost";
$dbname = "np02cs4s250015";
$user = "np02cs4s250015";
$pass = "w8LLj0P2PH"; // <-- type it manually

// If you accidentally pasted with spaces/newlines, this fixes it:
$user = trim($user);
$pass = trim($pass);
$dbname = trim($dbname);

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    global $host, $dbname, $user, $pass;

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // Try localhost (socket)
    try {
        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (Throwable $e) {
        // Try TCP explicitly
        $dsn = "mysql:host=127.0.0.1;dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    }
}

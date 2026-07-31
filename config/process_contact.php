<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($pdo) {
            try {
                $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $message]);
            } catch (PDOException $e) {
                // Silently skip DB error if table doesn't exist
            }
        }
        
        header("Location: index.php?status=success#contact");
        exit;
    } else {
        header("Location: index.php?status=error#contact");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
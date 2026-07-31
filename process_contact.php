<?php

require_once 'config/db.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    
    $name = isset($_POST['name']) ? trim(filter_var($_POST['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';
    $email = isset($_POST['email']) ? trim(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) : false;
    $message = isset($_POST['message']) ? trim(filter_var($_POST['message'], FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';

    
    if (!empty($name) && $email !== false && !empty($message)) {
        try {
            
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)");
            
            $result = $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':message' => $message
            ]);

            if ($result) {
                
                header("Location: index.php?status=success#contact");
                exit();
            }
        } catch (PDOException $e) {
            
            error_log("Database Error: " . $e->getMessage());
        }
    }

    
    header("Location: index.php?status=error#contact");
    exit();
} else {
    
    header("Location: index.php");
    exit();
}
?>

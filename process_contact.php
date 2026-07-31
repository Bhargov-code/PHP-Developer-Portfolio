<?php
// 1. Include database connection file
require_once 'config/db.php';

// 2. Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Sanitize and validate user inputs
    $name = isset($_POST['name']) ? trim(filter_var($_POST['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';
    $email = isset($_POST['email']) ? trim(filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) : false;
    $message = isset($_POST['message']) ? trim(filter_var($_POST['message'], FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';

    // Verify all fields are present and valid
    if (!empty($name) && $email !== false && !empty($message)) {
        try {
            // Prepare SQL query to insert message into MySQL database
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)");
            
            $result = $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':message' => $message
            ]);

            if ($result) {
                // Redirect back with success message
                header("Location: index.php?status=success#contact");
                exit();
            }
        } catch (PDOException $e) {
            // Log error if insertion fails
            error_log("Database Error: " . $e->getMessage());
        }
    }

    // Redirect back with error message if validation fails
    header("Location: index.php?status=error#contact");
    exit();
} else {
    // Redirect home if accessed directly without submitting the form
    header("Location: index.php");
    exit();
}
?>
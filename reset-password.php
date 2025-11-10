<?php

include 'db-connect.php'; // PDO connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     session_start();
    
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $new_password = $_POST['new_password'];

    if (empty($email) || empty($new_password)) {
        echo "All fields are required.";
        exit;
    }

    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "No account found with that email.";
        exit;
    }

    // Hash new password
    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

    // Update the password
    $update = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $update->execute([$hashedPassword, $email]);

    echo "Password reset successful! You can now <a href='login.html'>login</a>.";
}
?>

<?php
session_start();
include 'db-connect.php'; // your PDO connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        echo "Email and password are required.";
        exit;
    }

    // Check if user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo "Invalid email or password.";
        exit;
    }

    // Verify password
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        echo "Login successful! Welcome, " . htmlspecialchars($user['name']) . ".";
        // Optionally redirect:
        // header("Location: dashboard.php");
        // exit;
    } else {
        echo "Invalid email or password.";
    }
}
?>

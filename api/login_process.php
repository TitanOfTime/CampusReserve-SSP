<?php
require_once __DIR__ . '/../functions/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        header('Location: ../pages/login.php?error=' . urlencode('All fields are required'));
        exit;
    }
    
    // Attempt login
    $result = login_user($email, $password);
    
    if ($result['success']) {
        header('Location: ../pages/dashboard.php');
        exit;
    } else {
        header('Location: ../pages/login.php?error=' . urlencode($result['message']));
        exit;
    }
} else {
    header('Location: ../pages/login.php');
    exit;
}
?>

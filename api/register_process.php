<?php
require_once __DIR__ . '/../functions/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($password)) {
        header('Location: ../pages/register.php?error=' . urlencode('All fields are required'));
        exit;
    }
    
    if (strlen($password) < 6) {
        header('Location: ../pages/register.php?error=' . urlencode('Password must be at least 6 characters'));
        exit;
    }
    
    // Attempt registration
    $result = register_user($name, $email, $password);
    
    if ($result['success']) {
        // Auto-login after registration
        login_user($email, $password);
        header('Location: ../pages/dashboard.php');
        exit;
    } else {
        header('Location: ../pages/register.php?error=' . urlencode($result['message']));
        exit;
    }
} else {
    header('Location: ../pages/register.php');
    exit;
}
?>

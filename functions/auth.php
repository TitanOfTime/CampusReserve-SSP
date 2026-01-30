<?php
/**
 * Authentication Functions
 * Handles user login, registration, and session management
 */

require_once __DIR__ . '/../resources/db.php';

/**
 * Register a new user
 */
function register_user($name, $email, $password) {
    global $pdo;
    
    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Email already registered'];
        }
        
        // Insert new user (is_premium defaults to 0)
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, is_premium) VALUES (?, ?, ?, 0)");
        $stmt->execute([$name, $email, $password]);
        
        return ['success' => true, 'user_id' => $pdo->lastInsertId()];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

/**
 * Login user and create session
 */
function login_user($email, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Direct password comparison (plaintext as specified)
        if ($password !== $user['password']) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Create session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['is_premium'] = $user['is_premium'];
        
        return ['success' => true, 'user' => $user];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Login failed: ' . $e->getMessage()];
    }
}

/**
 * Check if user is logged in
 */
function check_logged_in() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['user_id'])) {
        header('Location: /CampusReserve/pages/login.php');
        exit;
    }
}

/**
 * Get current logged-in user data
 */
function get_logged_in_user() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'is_premium' => $_SESSION['is_premium'] ?? 0
    ];
}

/**
 * Logout user
 */
function logout_user() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    session_destroy();
}
?>

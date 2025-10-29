<?php
// auth_functions.php
// Save this file as: C:\xampp\htdocs\SukiKart\auth_functions.php

require_once 'config.php';

/**
 * Ensure default admin account exists
 */
function ensure_default_admin() {
    $conn = getDB();
    $check_admin = "SELECT * FROM users WHERE email = 'admin@sukikart.com'";
    $result = $conn->query($check_admin);

    if ($result->num_rows === 0) {
        $hashed_password = password_hash('Admin123!', PASSWORD_DEFAULT);
        $insert_admin = "INSERT INTO users (name, email, phone, password, user_type, is_active)
                         VALUES ('Admin User', 'admin@sukikart.com', '0000000000', '$hashed_password', 'admin', 1)";
        $conn->query($insert_admin);
    }

    $conn->close();
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Check if user is admin
 */
function is_admin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

/**
 * Check if user is seller or admin
 */
function is_seller() {
    return isset($_SESSION['user_type']) && in_array($_SESSION['user_type'], ['admin', 'seller']);
}

/**
 * Require login - redirect if not logged in
 */
function require_login() {
    if (!is_logged_in()) {
        $_SESSION['error'] = 'Please login to continue';
        header('Location: login.php');
        exit();
    }
}

/**
 * Require admin access
 */
function require_admin() {
    require_login();
    
    if (!is_admin() && !is_seller()) {
        $_SESSION['error'] = 'Access denied. Admin privileges required.';
        header('Location: browse.php');
        exit();
    }
}

/**
 * Redirect based on user type
 */
function redirect_by_user_type() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit();
    }
    
    $user_type = $_SESSION['user_type'];
    
    switch ($user_type) {
        case 'admin':
        case 'seller':
            header('Location: admin_dashboard.php');
            break;
        case 'buyer':
        default:
            header('Location: browse.php');
            break;
    }
    exit();
}

/**
 * Login user
 */
function login_user($email, $password) {
    $conn = getDB();

    // Make sure default admin exists
    ensure_default_admin();
    
    $email = $conn->real_escape_string($email);
    
    $sql = "SELECT * FROM users WHERE email = '$email' AND is_active = 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['logged_in'] = true;
            
            $conn->close();
            return true;
        }
    }
    
    $conn->close();
    return false;
}

/**
 * Register user
 */
function register_user($name, $email, $phone, $password, $user_type = 'buyer') {
    $conn = getDB();
    
    // Check if email exists
    $email_check = $conn->real_escape_string($email);
    $check_sql = "SELECT id FROM users WHERE email = '$email_check'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        $conn->close();
        return false;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Prepare data
    $name = $conn->real_escape_string($name);
    $email = $conn->real_escape_string($email);
    $phone = $conn->real_escape_string($phone);
    $user_type = $conn->real_escape_string($user_type);
    
    // Insert user
    $sql = "INSERT INTO users (name, email, phone, password, user_type, is_active) 
            VALUES ('$name', '$email', '$phone', '$hashed_password', '$user_type', 1)";
    
    $result = $conn->query($sql);
    $conn->close();
    
    return $result;
}

/**
 * Logout user
 */
function logout_user() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();

    header('Location: login.php');
    exit();
}
?>

<?php
/**
 * Authentication Functions
 */

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && ($_SESSION['user_role'] ?? '') === 'admin';
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    static $user = null;
    if ($user === null) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND is_active = 1");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        if (!$user) {
            session_destroy();
            return null;
        }
    }
    return $user;
}

function loginUser($email, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }

    // Set session
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];

    // Merge guest cart to DB cart
    mergeGuestCartToUser($user['id']);

    return ['success' => true, 'message' => 'Login successful', 'user' => [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ]];
}

function registerUser($name, $email, $phone, $password, $confirmPassword) {
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email address'];
    }
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters'];
    }
    if ($password !== $confirmPassword) {
        return ['success' => false, 'message' => 'Passwords do not match'];
    }

    $db = getDB();

    // Check existing
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([trim($email)]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Email already registered'];
    }

    // Create user
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([trim($name), trim($email), trim($phone), $hash]);
    $userId = $db->lastInsertId();

    // Auto login
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role'] = 'user';

    mergeGuestCartToUser($userId);

    return ['success' => true, 'message' => 'Registration successful', 'user' => [
        'id' => $userId,
        'name' => $name,
        'email' => $email,
        'role' => 'user'
    ]];
}

function logoutUser() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    session_start(); // restart for flash messages
}

function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('warning', 'Please login to continue');
        redirect('/user/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        setFlash('error', 'Access denied');
        redirect('/admin/login.php');
    }
}

function updateProfile($userId, $data) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE users SET name=?, phone=?, address=?, city=?, state=?, pincode=? WHERE id=?");
    $stmt->execute([
        trim($data['name']),
        trim($data['phone'] ?? ''),
        trim($data['address'] ?? ''),
        trim($data['city'] ?? ''),
        trim($data['state'] ?? ''),
        trim($data['pincode'] ?? ''),
        $userId
    ]);
    $_SESSION['user_name'] = $data['name'];
    return ['success' => true, 'message' => 'Profile updated'];
}

function changePassword($userId, $currentPassword, $newPassword, $confirmPassword) {
    if (strlen($newPassword) < 6) {
        return ['success' => false, 'message' => 'New password must be at least 6 characters'];
    }
    if ($newPassword !== $confirmPassword) {
        return ['success' => false, 'message' => 'Passwords do not match'];
    }
    $db = getDB();
    $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    if (!password_verify($currentPassword, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect'];
    }
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->execute([$hash, $userId]);
    return ['success' => true, 'message' => 'Password changed successfully'];
}

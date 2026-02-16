<?php
require_once __DIR__ . '/../config/database.php';

function adminStartSession() {
    if (session_status() === PHP_SESSION_NONE) session_start();
}

function isAdminLoggedIn(): bool {
    adminStartSession();
    return isset($_SESSION['admin_id']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function adminLogin(string $email, string $password): bool {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        adminStartSession();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_role'] = $admin['role'];
        $db->prepare("UPDATE admins SET last_login=NOW() WHERE id=?")->execute([$admin['id']]);
        return true;
    }
    return false;
}

function adminLogout() {
    adminStartSession();
    session_destroy();
    header('Location: login.php');
    exit;
}

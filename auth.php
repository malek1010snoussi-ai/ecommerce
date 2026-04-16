<?php
require_once __DIR__ . '/../config.php';

// Vérifier si l'utilisateur est connecté
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}

// Vérifier si l'utilisateur est admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

// Vérifier les credentials
function verifyCredentials($email, $password, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Enregistrer un nouvel utilisateur
function registerUser($name, $email, $password, $pdo) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = 'user'; // Par défaut, utilisateur normal
    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$name, $email, $hashed_password, $role]);
}
?>
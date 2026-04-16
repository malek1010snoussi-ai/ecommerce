<?php
require_once 'config.php';

// Supprimer l'ancien admin si existant
$pdo->exec("DELETE FROM users WHERE email = 'admin@dbech.com'");

// Créer un nouvel admin
$name = 'Administrateur';
$email = 'admin@dbech.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");

if ($stmt->execute([$name, $email, $hashed_password, $role])) {
    echo "✅ Compte admin créé avec succès !<br>";
    echo "📧 Email : <strong>admin@dbech.com</strong><br>";
    echo "🔑 Mot de passe : <strong>admin123</strong><br>";
    echo "<br><a href='login.php'>Se connecter</a>";
} else {
    echo "❌ Erreur lors de la création du compte admin";
}
?>
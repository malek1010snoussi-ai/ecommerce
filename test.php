<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM users");
$users = $stmt->fetchAll();

echo "<h2>Connexion réussie !</h2>";
echo "<p>Nombre d'utilisateurs : " . count($users) . "</p>";
?>
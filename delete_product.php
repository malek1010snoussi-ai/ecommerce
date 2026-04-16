<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est admin
if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Récupérer l'image pour la supprimer
$stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product) {
    // Supprimer l'image
    if ($product['image'] && file_exists('../images/' . $product['image'])) {
        unlink('../images/' . $product['image']);
    }
    
    // Supprimer le produit
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: dashboard.php?success=1');
exit;
?>
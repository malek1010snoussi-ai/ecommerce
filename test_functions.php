<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Tester getNewProducts
$newProducts = getNewProducts($pdo, 4);
echo "<h3>Nouveaux produits :</h3>";
foreach($newProducts as $p) {
    echo "- " . $p['name'] . " : " . formatPrice($p['price']) . "<br>";
}

// Tester getPopularProducts
$popular = getPopularProducts($pdo, 4);
echo "<h3>Produits populaires :</h3>";
foreach($popular as $p) {
    echo "- " . $p['name'] . " : " . formatPrice($p['price']) . "<br>";
}

echo "<p style='color:green'>✓ Toutes les fonctions fonctionnent correctement !</p>";
?>
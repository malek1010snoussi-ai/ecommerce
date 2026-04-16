<?php
// Formater le prix en TND
function formatPrice($price) {
    if($price == floor($price)) {
        return number_format($price, 0, ',', ' ') . ' DT';
    }
    return number_format($price, 3, ',', ' ') . ' DT';
}

// Récupérer tous les produits
function getAllProducts($pdo, $limit = null) {
    if ($limit) {
        $sql = "SELECT * FROM products ORDER BY id DESC LIMIT " . intval($limit);
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    } else {
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    }
    return $stmt->fetchAll();
}

// Récupérer les produits par catégorie
function getProductsByCategory($category, $pdo, $limit = null) {
    if ($limit) {
        $sql = "SELECT * FROM products WHERE category = ? ORDER BY id DESC LIMIT " . intval($limit);
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$category]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
        $stmt->execute([$category]);
    }
    return $stmt->fetchAll();
}

// Récupérer les produits populaires (basés sur les commandes)
function getPopularProducts($pdo, $limit = 4) {
    $sql = "SELECT p.*, COUNT(dc.id) as command_count 
            FROM products p
            LEFT JOIN details_commandes dc ON p.id = dc.produit_id
            GROUP BY p.id
            ORDER BY command_count DESC, p.id DESC
            LIMIT " . intval($limit);
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Récupérer les nouveaux produits
function getNewProducts($pdo, $limit = 4) {
    $sql = "SELECT * FROM products ORDER BY id DESC LIMIT " . intval($limit);
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Ajouter aux favoris
function addToFavorites($user_id, $product_id, $pdo) {
    // Vérifier si déjà dans les favoris
    $check = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND product_id = ?");
    $check->execute([$user_id, $product_id]);
    if ($check->rowCount() > 0) {
        return true;
    }
    
    $stmt = $pdo->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
    return $stmt->execute([$user_id, $product_id]);
}

// Retirer des favoris
function removeFromFavorites($user_id, $product_id, $pdo) {
    $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$user_id, $product_id]);
}

// Vérifier si produit est dans favoris
function isFavorite($user_id, $product_id, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    return $stmt->rowCount() > 0;
}

// Récupérer les favoris d'un utilisateur
function getUserFavorites($user_id, $pdo) {
    $stmt = $pdo->prepare("SELECT p.* FROM products p 
                           INNER JOIN favorites f ON p.id = f.product_id 
                           WHERE f.user_id = ? 
                           ORDER BY f.created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Rechercher des produits
function searchProducts($keyword, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY name");
    $search = "%$keyword%";
    $stmt->execute([$search, $search]);
    return $stmt->fetchAll();
}
?>
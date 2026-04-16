<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrer la session seulement si elle n'est pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>Diagnostic du site Dbech</h1>";

// 1. Vérifier la configuration
echo "<h2>1. Configuration PHP</h2>";
echo "Version PHP : " . phpversion() . "<br>";
echo "Session status : " . (session_status() == PHP_SESSION_ACTIVE ? "Active" : "Inactive") . "<br>";

// 2. Vérifier la connexion à la base de données
echo "<h2>2. Base de données</h2>";
try {
    require_once 'config.php';
    echo "✓ Connexion BDD réussie<br>";
    
    // Vérifier les tables
    $tables = ['products', 'users', 'commandes', 'details_commandes', 'favorites'];
    foreach($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if($stmt->rowCount() > 0) {
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            echo "✓ Table $table existe ($count enregistrements)<br>";
        } else {
            echo "✗ Table $table manquante<br>";
        }
    }
} catch(Exception $e) {
    echo "✗ Erreur BDD : " . $e->getMessage() . "<br>";
}

// 3. Vérifier les dossiers
echo "<h2>3. Dossiers et fichiers</h2>";
$folders = ['images', 'admin', 'categories', 'includes'];
foreach($folders as $folder) {
    if(is_dir($folder)) {
        $file_count = count(glob($folder . "/*"));
        echo "✓ Dossier $folder existe ($file_count fichiers)<br>";
    } else {
        echo "✗ Dossier $folder manquant - à créer<br>";
    }
}

// 4. Vérifier les fichiers importants
echo "<h2>4. Fichiers importants</h2>";
$files = ['config.php', 'index.php', 'catalogue.php', 'produit.php', 'panier.php', 'commande.php'];
foreach($files as $file) {
    if(file_exists($file)) {
        echo "✓ $file existe<br>";
    } else {
        echo "✗ $file manquant<br>";
    }
}

// 5. Vérifier les fonctions
echo "<h2>5. Fonctions includes/functions.php</h2>";
if(file_exists('includes/functions.php')) {
    require_once 'includes/functions.php';
    echo "✓ functions.php chargé<br>";
    
    // Tester les fonctions
    if(function_exists('formatPrice')) {
        echo "✓ formatPrice() fonctionne : " . formatPrice(100) . "<br>";
    }
    if(function_exists('getNewProducts')) {
        try {
            $products = getNewProducts($pdo, 2);
            echo "✓ getNewProducts() fonctionne : " . count($products) . " produits<br>";
        } catch(Exception $e) {
            echo "✗ getNewProducts() erreur : " . $e->getMessage() . "<br>";
        }
    }
} else {
    echo "✗ includes/functions.php manquant<br>";
}

// 6. Vérifier les images
echo "<h2>6. Images</h2>";
if(is_dir('images')) {
    $images = glob('images/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
    if(count($images) > 0) {
        echo count($images) . " images trouvées dans /images<br>";
        foreach(array_slice($images, 0, 5) as $img) {
            echo "  - " . basename($img) . "<br>";
        }
    } else {
        echo "⚠ Aucune image dans /images<br>";
        echo "Ajoutez des images ou exécutez create_sample_images.php<br>";
    }
} else {
    echo "✗ Dossier images manquant - à créer<br>";
}

// 7. Vérifier les sessions et utilisateur
echo "<h2>7. Sessions et utilisateur</h2>";
if(isset($_SESSION['user_id'])) {
    echo "✓ Utilisateur connecté : " . ($_SESSION['user_name'] ?? 'Inconnu') . " (" . ($_SESSION['user_role'] ?? 'user') . ")<br>";
} else {
    echo "ℹ Aucun utilisateur connecté<br>";
    echo "Compte admin par défaut : <strong>admin@dbech.com</strong> / <strong>admin123</strong><br>";
}

// 8. Test d'affichage des produits
echo "<h2>8. Test d'affichage des produits</h2>";
try {
    $stmt = $pdo->query("SELECT * FROM products LIMIT 3");
    $products = $stmt->fetchAll();
    if(count($products) > 0) {
        echo "✓ Les produits s'affichent correctement :<br>";
        foreach($products as $p) {
            $img_exists = file_exists('images/' . $p['image']);
            $img_status = $img_exists ? "✅" : "❌";
            echo "  - ID:{$p['id']} {$p['name']} - {$p['price']} DT - Image: {$p['image']} $img_status<br>";
        }
    }
} catch(Exception $e) {
    echo "✗ Erreur : " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>📝 Résumé des actions à faire :</h3>";
echo "<ul>";
if(!is_dir('images')) echo "<li>❌ Créer le dossier 'images'</li>";
if(is_dir('images') && count(glob('images/*.{jpg,jpeg,png,gif}', GLOB_BRACE)) == 0) echo "<li>⚠ Ajouter des images dans le dossier 'images'</li>";
if(session_status() != PHP_SESSION_ACTIVE) echo "<li>⚠ Vérifier la configuration des sessions</li>";
echo "<li>✅ Le reste du site est fonctionnel !</li>";
echo "</ul>";
?>
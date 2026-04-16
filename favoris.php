<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
requireLogin();

// Gestion des favoris
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    removeFromFavorites($_SESSION['user_id'], $product_id, $pdo);
    header('Location: favoris.php');
    exit;
}

$favorites = getUserFavorites($_SESSION['user_id'], $pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes favoris - Dbech Store</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo-area">
                <a href="index.php" class="logo">
                    <i class="fas fa-tshirt"></i>
                    <span>My Fashion<span class="logo-light">Store</span></span>
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="categories/homme.php">Homme</a></li>
                    <li><a href="categories/femme.php">Femme</a></li>
                    <li><a href="categories/enfant.php">Enfant</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="favoris.php" class="action-link active">
                    <i class="fas fa-heart"></i>
                    <span class="badge" id="favorisCount"><?php echo count($favorites); ?></span>
                </a>
                <a href="panier.php" class="action-link">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="badge" id="cartCount"><?php echo isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?></span>
                </a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <button class="user-btn">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown">
                            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <main class="favorites-page">
        <div class="favorites-container">
            <h1 class="page-title">
                <i class="fas fa-heart"></i>
                Mes favoris
                <span class="favorites-count">(<?php echo count($favorites); ?> articles)</span>
            </h1>

            <?php if(empty($favorites)): ?>
                <div class="empty-favorites">
                    <div class="empty-favorites-icon">
                        <i class="fas fa-heart-broken"></i>
                    </div>
                    <h2>Votre liste de favoris est vide</h2>
                    <p>Ajoutez des produits à vos favoris pour les retrouver facilement</p>
                    <div class="empty-favorites-actions">
                        <a href="catalogue.php" class="btn-primary">Découvrir les produits</a>
                        <a href="categories/homme.php" class="btn-secondary">Collection Homme</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="favorites-grid">
                    <?php foreach($favorites as $p): ?>
                    <div class="favorite-card">
                        <div class="favorite-image">
                            <img src="images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='https://picsum.photos/id/20/300/300'">
                            <button class="remove-favorite" data-id="<?php echo $p['id']; ?>" onclick="return confirm('Retirer des favoris ?')">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="favorite-info">
                            <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                            <div class="favorite-category"><?php echo ucfirst($p['category']); ?></div>
                            <div class="favorite-price"><?php echo formatPrice($p['price']); ?></div>
                            <div class="favorite-actions">
                                <a href="produit.php?id=<?php echo $p['id']; ?>" class="btn-view">Voir détails</a>
                                <button class="btn-add-cart" data-id="<?php echo $p['id']; ?>">
                                    <i class="fas fa-shopping-cart"></i> Ajouter
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-column">
                <div class="footer-logo">
                    <i class="fas fa-tshirt"></i>
                    <span>Dbech Store</span>
                </div>
                <p>Vêtements traditionnels de qualité</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Dbech Store - Tous droits réservés</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
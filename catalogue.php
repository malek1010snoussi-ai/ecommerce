<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Utiliser la table 'products' au lieu de 'produits'
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue - Dbech Store</title>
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
                    <span>My Fashion <span class="logo-light">Store</span></span>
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
                <button class="search-toggle" id="searchToggle">
                    <i class="fas fa-search"></i>
                </button>
                <a href="favoris.php" class="action-link">
                    <i class="fas fa-heart"></i>
                    <span class="badge" id="favorisCount">0</span>
                </a>
                <a href="panier.php" class="action-link">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="badge" id="cartCount">
                        <?php echo isset($_SESSION['panier']) ? array_sum($_SESSION['panier']) : 0; ?>
                    </span>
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
                <?php else: ?>
                    <a href="login.php" class="btn-login">Connexion</a>
                    <a href="register.php" class="btn-register">Inscription</a>
                <?php endif; ?>
            </div>
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <div class="search-bar" id="searchBar">
            <div class="search-container">
                <form method="GET" action="search.php">
                    <input type="text" name="q" placeholder="Rechercher un produit...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </header>

    <div class="mobile-nav" id="mobileNav">
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="categories/homme.php">Homme</a></li>
            <li><a href="categories/femme.php">Femme</a></li>
            <li><a href="categories/enfant.php">Enfant</a></li>
            <li><a href="favoris.php">Favoris</a></li>
            <li><a href="panier.php">Panier</a></li>
        </ul>
    </div>

    <main>
        <div class="catalog-container">
            <div class="catalog-header">
                <h1>Tous nos produits</h1>
                <p>Découvrez notre collection complète</p>
            </div>

            <?php if(empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-tshirt"></i>
                    <h3>Aucun produit disponible</h3>
                    <p>Notre catalogue est en cours de préparation</p>
                    <?php if(isAdmin()): ?>
                        <a href="admin/add_product.php" class="btn-primary">Ajouter un produit</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach($products as $p): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="images/<?php echo htmlspecialchars($p['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($p['name']); ?>" 
                                 onerror="this.src='https://picsum.photos/id/20/300/300'">
                            <div class="product-actions">
                                <button class="quick-view" data-id="<?php echo $p['id']; ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <button class="add-favorite" data-id="<?php echo $p['id']; ?>">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                            <div class="product-category"><?php echo ucfirst($p['category']); ?></div>
                            <div class="product-price"><?php echo formatPrice($p['price']); ?></div>
                            <a href="produit.php?id=<?php echo $p['id']; ?>" class="btn-product">Voir détails</a>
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
            <div class="footer-column">
                <h4>Liens rapides</h4>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="categories/homme.php">Homme</a></li>
                    <li><a href="categories/femme.php">Femme</a></li>
                    <li><a href="categories/enfant.php">Enfant</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Dbech Store - Tous droits réservés</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
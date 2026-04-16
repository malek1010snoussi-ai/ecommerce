<?php
require_once '../config.php';
require_once '../includes/functions.php';

$category = 'femme';
$products = getProductsByCategory($category, $pdo);

// Filtres
$sort = $_GET['sort'] ?? 'newest';
$price_min = isset($_GET['price_min']) ? (float)$_GET['price_min'] : 0;
$price_max = isset($_GET['price_max']) ? (float)$_GET['price_max'] : 1000;

// Trier les produits
usort($products, function($a, $b) use ($sort) {
    if ($sort === 'price_asc') return $a['price'] - $b['price'];
    if ($sort === 'price_desc') return $b['price'] - $a['price'];
    return $b['id'] - $a['id']; // newest
});

// Filtrer par prix
$products = array_filter($products, function($p) use ($price_min, $price_max) {
    return $p['price'] >= $price_min && $p['price'] <= $price_max;
});
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vêtements Femme - Dbech Store</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo-area">
                <a href="../index.php" class="logo">
                    <i class="fas fa-tshirt"></i>
                    <span>My Fashion  <span class="logo-light">Store</span></span>
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="../index.php">Accueil</a></li>
                    <li><a href="homme.php">Homme</a></li>
                    <li><a href="femme.php" class="active">Femme</a></li>
                    <li><a href="enfant.php">Enfant</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <button class="search-toggle" id="searchToggle">
                    <i class="fas fa-search"></i>
                </button>
                <a href="../favoris.php" class="action-link">
                    <i class="fas fa-heart"></i>
                    <span class="badge" id="favorisCount">0</span>
                </a>
                <a href="../panier.php" class="action-link">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="badge" id="cartCount">0</span>
                </a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <button class="user-btn">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown">
                            <a href="../profile.php"><i class="fas fa-user"></i> Mon profil</a>
                            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="../login.php" class="btn-login">Connexion</a>
                    <a href="../register.php" class="btn-register">Inscription</a>
                <?php endif; ?>
            </div>
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <div class="search-bar" id="searchBar">
            <div class="search-container">
                <form method="GET" action="../search.php">
                    <input type="text" name="q" placeholder="Rechercher un produit...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </header>

    <div class="mobile-nav" id="mobileNav">
        <ul>
            <li><a href="../index.php">Accueil</a></li>
            <li><a href="homme.php">Homme</a></li>
            <li><a href="femme.php">Femme</a></li>
            <li><a href="enfant.php">Enfant</a></li>
            <li><a href="../favoris.php">Favoris</a></li>
            <li><a href="../panier.php">Panier</a></li>
        </ul>
    </div>

    <main>
        <!-- Category Hero -->
        <section class="category-hero category-hero-femme">
            <div class="category-hero-content">
                <h1>Collection Femme</h1>
                <p>Élégance et raffinement pour la femme moderne</p>
                <div class="category-stats">
                    <span><i class="fas fa-tag"></i> <?php echo count($products); ?> produits</span>
                </div>
            </div>
        </section>

        <div class="catalog-container">
            <!-- Filters Sidebar -->
            <aside class="filters-sidebar">
                <h3><i class="fas fa-filter"></i> Filtres</h3>
                
                <div class="filter-group">
                    <h4>Prix (DT)</h4>
                    <div class="price-range">
                        <input type="range" id="priceMin" min="0" max="500" step="10" value="<?php echo $price_min; ?>">
                        <input type="range" id="priceMax" min="0" max="500" step="10" value="<?php echo $price_max; ?>">
                        <div class="price-inputs">
                            <input type="number" id="minPriceInput" placeholder="Min" value="<?php echo $price_min; ?>">
                            <span>-</span>
                            <input type="number" id="maxPriceInput" placeholder="Max" value="<?php echo $price_max; ?>">
                        </div>
                    </div>
                </div>
                
                <button class="btn-apply-filters" id="applyFilters">Appliquer les filtres</button>
                <a href="femme.php" class="btn-reset-filters">Réinitialiser</a>
            </aside>

            <!-- Products Grid -->
            <div class="catalog-main">
                <div class="catalog-header">
                    <h2>Vêtements Femme</h2>
                    <div class="sort-options">
                        <label>Trier par :</label>
                        <select id="sortSelect">
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Plus récents</option>
                            <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Prix croissant</option>
                            <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Prix décroissant</option>
                        </select>
                    </div>
                </div>
                
                <?php if(empty($products)): ?>
                    <div class="empty-state">
                        <i class="fas fa-tshirt"></i>
                        <h3>Aucun produit trouvé</h3>
                        <p>Essayez de modifier vos filtres</p>
                        <a href="femme.php" class="btn-primary">Voir tous les produits</a>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach($products as $p): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="../images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='https://picsum.photos/id/30/300/300'">
                                <div class="product-actions">
                                    <button class="quick-view" data-id="<?php echo $p['id']; ?>"><i class="fas fa-eye"></i></button>
                                    <?php if(isset($_SESSION['user_id'])): ?>
                                        <button class="add-favorite" data-id="<?php echo $p['id']; ?>"><i class="fas fa-heart"></i></button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                                <div class="product-category"><?php echo ucfirst($p['category']); ?></div>
                                <div class="product-price"><?php echo formatPrice($p['price']); ?></div>
                                <a href="../produit.php?id=<?php echo $p['id']; ?>" class="btn-product">Voir détails</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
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
                    <li><a href="../index.php">Accueil</a></li>
                    <li><a href="homme.php">Homme</a></li>
                    <li><a href="femme.php">Femme</a></li>
                    <li><a href="enfant.php">Enfant</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Dbech Store - Tous droits réservés</p>
        </div>
    </footer>

    <script src="../script.js"></script>
</body>
</html>
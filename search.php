<?php
require_once 'config.php';
require_once 'includes/functions.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$products = [];
$product_count = 0;

if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY name");
    $search_term = "%$search%";
    $stmt->execute([$search_term, $search_term]);
    $products = $stmt->fetchAll();
    $product_count = count($products);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche : <?php echo htmlspecialchars($search); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .search-page {
            background: #f9fafb;
            min-height: 60vh;
        }
        .search-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem;
        }
        .search-header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .search-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #1a1a2e;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .search-title i {
            color: #667eea;
            font-size: 1.8rem;
        }
        .search-query {
            color: #667eea;
            font-weight: 700;
        }
        .search-count {
            color: #6b7280;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .search-form-large {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .search-form-large input {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .search-form-large input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        .search-form-large button {
            padding: 1rem 2rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .search-form-large button:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        .empty-search {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .empty-search-icon {
            font-size: 4rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }
        .empty-search h3 {
            margin-bottom: 0.5rem;
            color: #1a1a2e;
        }
        .empty-search p {
            color: #6b7280;
            margin-bottom: 2rem;
        }
        .empty-search-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }
        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .product-image {
            position: relative;
            aspect-ratio: 1;
            overflow: hidden;
        }
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        .product-actions {
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 1rem;
            background: rgba(255,255,255,0.9);
            transition: bottom 0.3s ease;
        }
        .product-card:hover .product-actions {
            bottom: 0;
        }
        .product-actions button {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: white;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #4b5563;
        }
        .product-actions button:hover {
            background: #667eea;
            color: white;
        }
        .product-info {
            padding: 1rem;
        }
        .product-info h3 {
            font-size: 1rem;
            margin-bottom: 0.25rem;
            color: #1a1a2e;
        }
        .product-category {
            font-size: 0.75rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
        }
        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .btn-product {
            display: block;
            text-align: center;
            padding: 0.5rem;
            background: #f3f4f6;
            color: #4b5563;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .btn-product:hover {
            background: #667eea;
            color: white;
        }
        @media (max-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 768px) {
            .search-container {
                padding: 1rem;
            }
            .search-header {
                padding: 1.5rem;
            }
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .search-form-large {
                flex-direction: column;
            }
            .search-form-large button {
                padding: 0.75rem;
            }
        }
        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
            .search-title {
                font-size: 1.2rem;
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body class="search-page">
    <header class="main-header">
        <div class="header-container">
            <div class="logo-area">
                <a href="index.php" class="logo">
                    <i class="fas fa-tshirt"></i>
                    <span>My <span class="logo-light">Fashion Shop</span></span>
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
    </header>

    <main>
        <div class="search-container">
            <div class="search-header">
                <div class="search-title">
                    <i class="fas fa-search"></i>
                    <h1>Recherche : <span class="search-query">"<?php echo htmlspecialchars($search); ?>"</span></h1>
                </div>
                
                <div class="search-count">
                    <?php if(!empty($search)): ?>
                        <i class="fas fa-list"></i> <?php echo $product_count; ?> résultat(s) trouvé(s)
                    <?php endif; ?>
                </div>
                
                <form method="GET" action="search.php" class="search-form-large">
                    <input type="text" name="q" placeholder="Rechercher un produit..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off">
                    <button type="submit"><i class="fas fa-search"></i> Rechercher</button>
                </form>
            </div>

            <?php if(empty($search)): ?>
                <div class="empty-search">
                    <div class="empty-search-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>Que cherchez-vous ?</h3>
                    <p>Utilisez la barre de recherche ci-dessus pour trouver vos produits préférés</p>
                    <div class="empty-search-actions">
                        <a href="catalogue.php" class="btn-primary">Voir tout le catalogue</a>
                        <a href="categories/homme.php" class="btn-secondary">Collection Homme</a>
                    </div>
                </div>
            <?php elseif($product_count == 0): ?>
                <div class="empty-search">
                    <div class="empty-search-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3>Aucun résultat trouvé</h3>
                    <p>Nous n'avons pas trouvé de produit correspondant à "<strong><?php echo htmlspecialchars($search); ?></strong>"</p>
                    <p>Essayez avec d'autres mots-clés ou parcourez nos catégories</p>
                    <div class="empty-search-actions">
                        <a href="catalogue.php" class="btn-primary">Voir tous les produits</a>
                        <a href="categories/femme.php" class="btn-secondary">Collection Femme</a>
                    </div>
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
                            <div class="product-category">
                                <i class="fas fa-tag"></i> <?php echo ucfirst($p['category']); ?>
                            </div>
                            <div class="product-price"><?php echo formatPrice($p['price']); ?></div>
                            <a href="produit.php?id=<?php echo $p['id']; ?>" class="btn-product">
                                Voir détails <i class="fas fa-arrow-right"></i>
                            </a>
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
                    <span>My Fashion Shop</span>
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
            <p>&copy; 2025 My Fashion Shop - Tous droits réservés</p>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Quick view functionality
        document.querySelectorAll('.quick-view').forEach(btn => {
            btn.addEventListener('click', function() {
                const productId = this.dataset.id;
                window.location.href = `produit.php?id=${productId}`;
            });
        });
    </script>
</body>
</html>
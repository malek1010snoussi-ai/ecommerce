<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Récupérer les produits
$newProducts = getNewProducts($pdo, 8);
$popularProducts = getPopularProducts($pdo, 8);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fashion Shop - Vêtements traditionnels</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Styles supplémentaires pour l'image hero */
        .hero-image-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .hero-image-wrapper img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }
        .hero-image-wrapper:hover img {
            transform: scale(1.05);
        }
        .hero-stats {
            position: absolute;
            bottom: 20px;
            right: 20px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 1.5rem;
            border-radius: 16px;
            display: flex;
            gap: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .stat {
            text-align: center;
        }
        .stat-number {
            display: block;
            font-size: 1.3rem;
            font-weight: 700;
            color: #667eea;
        }
        .stat-label {
            font-size: 0.75rem;
            color: #6b7280;
        }
        @media (max-width: 768px) {
            .hero-stats {
                padding: 0.5rem 1rem;
                gap: 1rem;
                bottom: 10px;
                right: 10px;
            }
            .stat-number {
                font-size: 1rem;
            }
            .stat-label {
                font-size: 0.65rem;
            }
        }
    </style>
</head>
<body>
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
                    <li><a href="index.php" class="active">Accueil</a></li>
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
                            <a href="profile.php"><i class="fas fa-user"></i> Mon profil</a>
                            <a href="commandes.php"><i class="fas fa-box"></i> Mes commandes</a>
                            <?php if(isAdmin()): ?>
                                <a href="admin/dashboard.php"><i class="fas fa-shield-alt"></i> Administration</a>
                            <?php endif; ?>
                            <hr>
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
        
        <!-- Search Bar -->
        <div class="search-bar" id="searchBar">
            <div class="search-container">
                <form method="GET" action="search.php">
                    <input type="text" name="q" placeholder="Rechercher un produit..." autocomplete="off">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <div class="mobile-nav" id="mobileNav">
        <ul>
            <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
            <li><a href="categories/homme.php"><i class="fas fa-male"></i> Homme</a></li>
            <li><a href="categories/femme.php"><i class="fas fa-female"></i> Femme</a></li>
            <li><a href="categories/enfant.php"><i class="fas fa-child"></i> Enfant</a></li>
            <li><a href="favoris.php"><i class="fas fa-heart"></i> Favoris</a></li>
            <li><a href="panier.php"><i class="fas fa-shopping-bag"></i> Panier</a></li>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Connexion</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> Inscription</a></li>
            <?php else: ?>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <main>
        <!-- Hero Section avec image de vêtements -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <span class="hero-badge">Collection 2025</span>
                    <h1>L'élégance <span class="highlight">traditionnelle</span><br>à portée de main</h1>
                    <p>Découvrez notre collection de vêtements traditionnels, alliant authenticité et modernité. Qualité artisanale et designs uniques.</p>
                    <div class="hero-buttons">
                        <a href="catalogue.php" class="btn-primary">Découvrir <i class="fas fa-arrow-right"></i></a>
                        <a href="categories/homme.php" class="btn-secondary">Collection Homme</a>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="hero-image-wrapper">
                        <!-- Image de vêtements - Vous pouvez remplacer par votre propre image -->
                        <img src="images/hero-clothes.jpg" alt="Vêtements traditionnels" onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=600'">
                        <div class="hero-stats">
                            <div class="stat">
                                <span class="stat-number">100+</span>
                                <span class="stat-label">Modèles</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number">50k+</span>
                                <span class="stat-label">Clients</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories Section -->
        <section class="categories-section">
            <div class="section-header">
                <h2>Nos catégories</h2>
                <p>Découvrez notre sélection par catégorie</p>
            </div>
            <div class="categories-grid">
                <a href="categories/homme.php" class="category-card category-homme">
                    <div class="category-icon">
                        <i class="fas fa-male"></i>
                    </div>
                    <h3>Homme</h3>
                    <p>Vêtements traditionnels pour homme</p>
                    <span class="category-btn">Voir la collection <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="categories/femme.php" class="category-card category-femme">
                    <div class="category-icon">
                        <i class="fas fa-female"></i>
                    </div>
                    <h3>Femme</h3>
                    <p>Vêtements traditionnels pour femme</p>
                    <span class="category-btn">Voir la collection <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="categories/enfant.php" class="category-card category-enfant">
                    <div class="category-icon">
                        <i class="fas fa-child"></i>
                    </div>
                    <h3>Enfant</h3>
                    <p>Vêtements traditionnels pour enfant</p>
                    <span class="category-btn">Voir la collection <i class="fas fa-arrow-right"></i></span>
                </a>
            </div>
        </section>

        <!-- New Products Section -->
        <section class="products-section">
            <div class="section-header">
                <h2>Nouveautés</h2>
                <p>Les dernières arrivages de la saison</p>
                <a href="catalogue.php?filter=new" class="view-all">Voir tout <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="products-grid">
                <?php foreach($newProducts as $p): ?>
                <div class="product-card">
                    <div class="product-badge badge-new">Nouveau</div>
                    <div class="product-image">
                        <img src="images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=300'">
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
                        <a href="produit.php?id=<?php echo $p['id']; ?>" class="btn-product">Voir détails</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Popular Products Section -->
        <section class="products-section bg-light">
            <div class="section-header">
                <h2>Produits populaires</h2>
                <p>Les favoris de nos clients</p>
                <a href="catalogue.php?filter=popular" class="view-all">Voir tout <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="products-grid">
                <?php foreach($popularProducts as $p): ?>
                <div class="product-card">
                    <div class="product-badge badge-popular">⭐ Populaire</div>
                    <div class="product-image">
                        <img src="images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=300'">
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
                        <a href="produit.php?id=<?php echo $p['id']; ?>" class="btn-product">Voir détails</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-truck"></i>
                    <h4>Livraison rapide</h4>
                    <p>Livraison sous 3-5 jours ouvrés</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-undo-alt"></i>
                    <h4>Retours gratuits</h4>
                    <p>Retour sous 14 jours</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-lock"></i>
                    <h4>Paiement sécurisé</h4>
                    <p>Transactions 100% sécurisées</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-headset"></i>
                    <h4>Support client</h4>
                    <p>Service client 7j/7</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-column">
                <div class="footer-logo">
                    <i class="fas fa-tshirt"></i>
                    <span>My Fashion Shop</span>
                </div>
                <p>Vêtements traditionnels de qualité, fabriqués avec passion et authenticité.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Catégories</h4>
                <ul>
                    <li><a href="categories/homme.php">Homme</a></li>
                    <li><a href="categories/femme.php">Femme</a></li>
                    <li><a href="categories/enfant.php">Enfant</a></li>
                    <li><a href="catalogue.php">Tous les produits</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Mon compte</h4>
                <ul>
                    <li><a href="login.php">Connexion</a></li>
                    <li><a href="register.php">Inscription</a></li>
                    <li><a href="panier.php">Mon panier</a></li>
                    <li><a href="favoris.php">Mes favoris</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Newsletter</h4>
                <p>Recevez nos offres exclusives</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Votre email">
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 My Fashion Shop - Tous droits réservés</p>
            <div class="payment-methods">
                <i class="fab fa-cc-visa"></i>
                <i class="fab fa-cc-mastercard"></i>
                <i class="fab fa-cc-paypal"></i>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
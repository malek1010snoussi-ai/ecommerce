<?php
require_once 'config.php';
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: catalogue.php');
    exit;
}

// Ajouter au panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $quantite = (int)$_POST['quantite'];
    
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] += $quantite;
    } else {
        $_SESSION['panier'][$id] = $quantite;
    }
    
    $_SESSION['message'] = 'Produit ajouté au panier !';
    header('Location: panier.php');
    exit;
}

// Récupérer les produits similaires (même catégorie)
$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category'], $id]);
$similar_products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Dbech Store</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .product-detail-page {
            background: #f9fafb;
            min-height: 60vh;
        }
        .product-detail-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem;
        }
        .product-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }
        .product-detail-image {
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        .product-detail-image img {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .product-detail-info h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #1a1a2e;
        }
        .product-detail-category {
            display: inline-block;
            background: #f3f4f6;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }
        .product-detail-price {
            font-size: 2rem;
            font-weight: 700;
            color: #667eea;
            margin: 1rem 0;
        }
        .product-detail-description {
            margin: 1.5rem 0;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        .product-detail-description h3 {
            margin-bottom: 0.5rem;
            color: #1a1a2e;
        }
        .product-detail-description p {
            color: #4b5563;
            line-height: 1.6;
        }
        .product-detail-form {
            margin: 1.5rem 0;
        }
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .quantity-selector label {
            font-weight: 500;
            color: #4b5563;
        }
        .quantity-selector input {
            width: 80px;
            padding: 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            text-align: center;
            font-size: 1rem;
        }
        .btn-add-to-cart {
            width: 100%;
            padding: 1rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        .btn-add-to-cart:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        .btn-add-favorite {
            display: block;
            text-align: center;
            padding: 0.75rem;
            background: #f3f4f6;
            color: #ef4444;
            text-decoration: none;
            border-radius: 12px;
            margin-top: 1rem;
            transition: all 0.3s ease;
        }
        .btn-add-favorite:hover {
            background: #fee2e2;
        }
        .similar-products {
            margin-top: 2rem;
        }
        .similar-products h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #1a1a2e;
        }
        .similar-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }
        .similar-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            text-decoration: none;
            color: inherit;
        }
        .similar-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .similar-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .similar-info {
            padding: 1rem;
            text-align: center;
        }
        .similar-info h4 {
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
            color: #1a1a2e;
        }
        .similar-price {
            color: #667eea;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .product-detail-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .product-detail-image {
                position: static;
            }
            .similar-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 480px) {
            .similar-grid {
                grid-template-columns: 1fr;
            }
            .product-detail-container {
                padding: 1rem;
            }
            .product-detail-info h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body class="product-detail-page">
    <header class="main-header">
        <div class="header-container">
            <div class="logo-area">
                <a href="index.php" class="logo">
                    <i class="fas fa-tshirt"></i>
                    <span>Dbech <span class="logo-light">Store</span></span>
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
        <div class="product-detail-container">
            <div class="product-detail-grid">
                <div class="product-detail-image">
                    <img src="images/<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='https://picsum.photos/id/20/500/500'">
                </div>
                <div class="product-detail-info">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    <div class="product-detail-category">
                        <i class="fas fa-tag"></i> <?php echo ucfirst($product['category']); ?>
                    </div>
                    <div class="product-detail-price"><?php echo formatPrice($product['price']); ?></div>
                    <div class="product-detail-description">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                    
                    <form method="POST" class="product-detail-form">
                        <div class="quantity-selector">
                            <label>Quantité :</label>
                            <input type="number" name="quantite" value="1" min="1" max="99">
                        </div>
                        <button type="submit" name="ajouter" class="btn-add-to-cart">
                            <i class="fas fa-shopping-cart"></i> Ajouter au panier
                        </button>
                    </form>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="favoris.php?add=<?php echo $product['id']; ?>" class="btn-add-favorite">
                            <i class="fas fa-heart"></i> Ajouter aux favoris
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if(!empty($similar_products)): ?>
            <div class="similar-products">
                <h3>Produits similaires</h3>
                <div class="similar-grid">
                    <?php foreach($similar_products as $similar): ?>
                    <a href="produit.php?id=<?php echo $similar['id']; ?>" class="similar-card">
                        <img src="images/<?php echo htmlspecialchars($similar['image']); ?>" 
                             alt="<?php echo htmlspecialchars($similar['name']); ?>"
                             onerror="this.src='https://picsum.photos/id/20/200/200'">
                        <div class="similar-info">
                            <h4><?php echo htmlspecialchars($similar['name']); ?></h4>
                            <div class="similar-price"><?php echo formatPrice($similar['price']); ?></div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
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
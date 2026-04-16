<?php
require_once 'config.php';
require_once 'includes/functions.php';

$message = isset($_SESSION['message']) ? $_SESSION['message'] : '';
unset($_SESSION['message']);

$panier = isset($_SESSION['panier']) ? $_SESSION['panier'] : [];
$produits_panier = [];
$total = 0;

if (!empty($panier)) {
    $ids = array_keys($panier);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $produits_data = $stmt->fetchAll();
    
    foreach ($produits_data as $p) {
        $quantite = $panier[$p['id']];
        $produits_panier[] = [
            'produit' => $p,
            'quantite' => $quantite,
            'sous_total' => $p['price'] * $quantite
        ];
        $total += $p['price'] * $quantite;
    }
}

// Mettre à jour quantité
if (isset($_POST['update'])) {
    foreach ($_POST['quantites'] as $id => $qte) {
        if ($qte > 0) {
            $_SESSION['panier'][$id] = (int)$qte;
        } else {
            unset($_SESSION['panier'][$id]);
        }
    }
    header('Location: panier.php');
    exit;
}

// Supprimer un produit
if (isset($_GET['supprimer'])) {
    $id_suppr = (int)$_GET['supprimer'];
    unset($_SESSION['panier'][$id_suppr]);
    header('Location: panier.php');
    exit;
}

// Vider le panier
if (isset($_GET['vider'])) {
    $_SESSION['panier'] = [];
    header('Location: panier.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon panier - My fashion store</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-page {
            min-height: 60vh;
            background: #f9fafb;
        }
        .cart-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem;
        }
        .page-title {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #1a1a2e;
        }
        .cart-count {
            font-size: 1rem;
            color: #6b7280;
            font-weight: normal;
        }
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .empty-cart-icon {
            font-size: 4rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }
        .empty-cart h2 {
            margin-bottom: 0.5rem;
            color: #1a1a2e;
        }
        .empty-cart p {
            color: #6b7280;
            margin-bottom: 2rem;
        }
        .empty-cart-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 2rem;
        }
        .cart-items {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .cart-header {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1fr 0.5fr;
            padding: 1rem 0;
            border-bottom: 2px solid #e5e7eb;
            font-weight: 600;
            color: #4b5563;
        }
        .cart-item {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1fr 0.5fr;
            align-items: center;
            padding: 1.5rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .cart-product {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .cart-product img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
        }
        .cart-product-info h4 {
            margin-bottom: 0.25rem;
            color: #1a1a2e;
        }
        .cart-product-category {
            font-size: 0.75rem;
            color: #9ca3af;
        }
        .cart-price, .cart-total {
            font-weight: 500;
            color: #1a1a2e;
        }
        .cart-quantity input {
            width: 70px;
            padding: 0.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            text-align: center;
        }
        .remove-item {
            color: #ef4444;
            text-decoration: none;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }
        .remove-item:hover {
            color: #dc2626;
        }
        .cart-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            padding-top: 1rem;
        }
        .btn-update-cart, .btn-clear-cart {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-update-cart {
            background: #4b5563;
            color: white;
        }
        .btn-update-cart:hover {
            background: #374151;
        }
        .btn-clear-cart {
            background: #fee2e2;
            color: #dc2626;
            text-decoration: none;
        }
        .btn-clear-cart:hover {
            background: #fecaca;
        }
        .cart-summary {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        .cart-summary h3 {
            margin-bottom: 1.5rem;
            color: #1a1a2e;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            color: #4b5563;
        }
        .summary-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 0.75rem 0;
        }
        .summary-row.total {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1a1a2e;
        }
        .btn-checkout {
            display: block;
            text-align: center;
            padding: 1rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 12px;
            margin-top: 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-checkout:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        .continue-shopping {
            display: block;
            text-align: center;
            padding: 0.75rem;
            color: #667eea;
            text-decoration: none;
            margin-top: 1rem;
            transition: color 0.3s ease;
        }
        .continue-shopping:hover {
            color: #5a67d8;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
            .cart-header {
                display: none;
            }
            .cart-item {
                grid-template-columns: 1fr;
                gap: 1rem;
                text-align: center;
            }
            .cart-product {
                justify-content: center;
                flex-direction: column;
                text-align: center;
            }
            .cart-actions {
                justify-content: center;
            }
            .cart-summary {
                position: static;
            }
        }
    </style>
</head>
<body class="cart-page">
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
                <a href="favoris.php" class="action-link">
                    <i class="fas fa-heart"></i>
                    <span class="badge" id="favorisCount">0</span>
                </a>
                <a href="panier.php" class="action-link active">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="badge" id="cartCount"><?php echo array_sum($panier); ?></span>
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
        <div class="cart-container">
            <h1 class="page-title">
                <i class="fas fa-shopping-bag"></i>
                Mon panier
                <span class="cart-count">(<?php echo count($produits_panier); ?> articles)</span>
            </h1>

            <?php if($message): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $message; ?></span>
                </div>
            <?php endif; ?>

            <?php if(empty($produits_panier)): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h2>Votre panier est vide</h2>
                    <p>Découvrez nos collections et ajoutez des articles à votre panier</p>
                    <div class="empty-cart-actions">
                        <a href="catalogue.php" class="btn-primary">Découvrir les produits</a>
                        <a href="categories/homme.php" class="btn-secondary">Collection Homme</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="cart-content">
                    <div class="cart-items">
                        <div class="cart-header">
                            <div>Produit</div>
                            <div>Prix unitaire</div>
                            <div>Quantité</div>
                            <div>Total</div>
                            <div></div>
                        </div>
                        
                        <form method="POST" id="cartForm">
                            <?php foreach($produits_panier as $item): ?>
                            <div class="cart-item">
                                <div class="cart-product">
                                    <img src="images/<?php echo htmlspecialchars($item['produit']['image']); ?>" 
                                         alt="<?php echo htmlspecialchars($item['produit']['name']); ?>"
                                         onerror="this.src='https://picsum.photos/id/20/80/80'">
                                    <div class="cart-product-info">
                                        <h4><?php echo htmlspecialchars($item['produit']['name']); ?></h4>
                                        <span class="cart-product-category"><?php echo ucfirst($item['produit']['category']); ?></span>
                                    </div>
                                </div>
                                <div class="cart-price"><?php echo formatPrice($item['produit']['price']); ?></div>
                                <div class="cart-quantity">
                                    <input type="number" name="quantites[<?php echo $item['produit']['id']; ?>]" 
                                           value="<?php echo $item['quantite']; ?>" min="0" max="99">
                                </div>
                                <div class="cart-total"><?php echo formatPrice($item['sous_total']); ?></div>
                                <div>
                                    <a href="?supprimer=<?php echo $item['produit']['id']; ?>" class="remove-item" onclick="return confirm('Supprimer cet article ?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="cart-actions">
                                <button type="submit" name="update" class="btn-update-cart">
                                    <i class="fas fa-sync-alt"></i> Mettre à jour
                                </button>
                                <a href="?vider=1" class="btn-clear-cart" onclick="return confirm('Vider tout le panier ?')">
                                    <i class="fas fa-trash-alt"></i> Vider le panier
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="cart-summary">
                        <h3>Récapitulatif</h3>
                        <div class="summary-row">
                            <span>Sous-total</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Livraison</span>
                            <span>Calculé à l'étape suivante</span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                        <a href="commande.php" class="btn-checkout">
                            <i class="fas fa-arrow-right"></i> Passer la commande
                        </a>
                        <a href="catalogue.php" class="continue-shopping">
                            <i class="fas fa-arrow-left"></i> Continuer mes achats
                        </a>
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
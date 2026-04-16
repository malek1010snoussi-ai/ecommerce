<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Vérifier si le panier n'est pas vide
if (empty($_SESSION['panier'])) {
    header('Location: catalogue.php');
    exit;
}

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);
    $code_postal = trim($_POST['code_postal']);
    $telephone = trim($_POST['telephone']);
    $livraison = $_POST['livraison'] ?? 'standard';
    $notes = trim($_POST['notes']);
    
    if (empty($nom) || empty($email) || empty($adresse) || empty($ville) || empty($telephone)) {
        $erreur = 'Veuillez remplir tous les champs obligatoires';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Veuillez entrer une adresse email valide';
    } else {
        try {
            $pdo->beginTransaction();
            
            // Insérer la commande
            $stmt = $pdo->prepare("INSERT INTO commandes (nom_client, email, adresse, ville, code_postal, telephone, mode_livraison, notes, date_commande) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$nom, $email, $adresse, $ville, $code_postal, $telephone, $livraison, $notes]);
            $commande_id = $pdo->lastInsertId();
            
            // Insérer les détails
            $stmt = $pdo->prepare("INSERT INTO details_commandes (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
            
            foreach ($_SESSION['panier'] as $produit_id => $quantite) {
                // Récupérer le prix du produit
                $prix_stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
                $prix_stmt->execute([$produit_id]);
                $prix = $prix_stmt->fetchColumn();
                
                $stmt->execute([$commande_id, $produit_id, $quantite, $prix]);
            }
            
            $pdo->commit();
            
            // Vider le panier
            $_SESSION['panier'] = [];
            $succes = 'Merci pour votre commande ! Un email de confirmation vous a été envoyé.';
            
        } catch(Exception $e) {
            $pdo->rollBack();
            $erreur = 'Erreur lors de l\'enregistrement de la commande';
        }
    }
}

// Récupérer les produits du panier pour affichage
$panier = $_SESSION['panier'];
$produits_commande = [];
$total = 0;

if (!empty($panier)) {
    $ids = array_keys($panier);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $produits_data = $stmt->fetchAll();
    
    foreach ($produits_data as $p) {
        $quantite = $panier[$p['id']];
        $sous_total = $p['price'] * $quantite;
        $produits_commande[] = [
            'produit' => $p,
            'quantite' => $quantite,
            'sous_total' => $sous_total
        ];
        $total += $sous_total;
    }
}

// Frais de livraison
$frais_livraison = ($total > 100) ? 0 : 12.500;
$total_ttc = $total + $frais_livraison;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .checkout-page {
            background: linear-gradient(135deg, #f5f7ff 0%, #f0f2ff 100%);
            min-height: 60vh;
        }
        .checkout-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem;
        }
        .checkout-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .checkout-header h1 {
            font-size: 2rem;
            color: #1a1a2e;
            margin-bottom: 0.5rem;
        }
        .checkout-header p {
            color: #6b7280;
        }
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 450px;
            gap: 2rem;
        }
        /* Formulaire */
        .checkout-form {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .form-section h3 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            color: #1a1a2e;
        }
        .form-section h3 i {
            color: #667eea;
            font-size: 1.3rem;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group.full-width {
            grid-column: span 2;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
            font-size: 0.9rem;
        }
        label .required {
            color: #ef4444;
            margin-left: 0.25rem;
        }
        label .optional {
            color: #9ca3af;
            font-weight: normal;
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }
        input, textarea, select {
            width: 100%;
            padding: 0.875rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        input.error, select.error {
            border-color: #ef4444;
        }
        .error-message {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        /* Résumé commande */
        .order-summary {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        .order-summary h3 {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            color: #1a1a2e;
        }
        .order-items {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 1rem;
        }
        .order-item {
            display: flex;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .order-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .order-item-details {
            flex: 1;
        }
        .order-item-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #1a1a2e;
        }
        .order-item-price {
            font-size: 0.85rem;
            color: #6b7280;
        }
        .order-item-quantity {
            font-size: 0.8rem;
            color: #9ca3af;
        }
        .order-item-total {
            font-weight: 600;
            color: #667eea;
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
            margin: 0.5rem 0;
        }
        .summary-row.total {
            font-weight: 700;
            font-size: 1.2rem;
            color: #1a1a2e;
            border-top: 2px solid #e5e7eb;
            margin-top: 0.5rem;
            padding-top: 1rem;
        }
        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(102,126,234,0.4);
        }
        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .alert-error, .alert-success {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }
        .back-to-cart {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #667eea;
            text-decoration: none;
            margin-top: 1rem;
        }
        @media (max-width: 968px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
            .order-summary {
                position: static;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
            .form-group.full-width {
                grid-column: span 1;
            }
        }
        @media (max-width: 768px) {
            .checkout-container {
                padding: 1rem;
            }
            .checkout-form, .order-summary {
                padding: 1.5rem;
            }
            .checkout-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body class="checkout-page">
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
                    <span class="badge">0</span>
                </a>
                <a href="panier.php" class="action-link">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="badge"><?php echo array_sum($panier); ?></span>
                </a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <button class="user-btn">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        </button>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn-login">Connexion</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <div class="checkout-container">
            <div class="checkout-header">
                <h1>Finaliser ma commande</h1>
                <p>Complétez vos informations pour valider votre commande</p>
            </div>

            <?php if($succes): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo $succes; ?></span>
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="index.php" class="btn-primary">Retour à l'accueil</a>
                </div>
            <?php else: ?>
                <?php if($erreur): ?>
                    <div class="alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $erreur; ?></span>
                    </div>
                <?php endif; ?>

                <div class="checkout-grid">
                    <!-- Formulaire -->
                    <form method="POST" class="checkout-form" id="checkoutForm">
                        <div class="form-section">
                            <h3><i class="fas fa-user"></i> Informations personnelles</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Nom complet <span class="required">*</span></label>
                                    <input type="text" name="nom" id="nom" required>
                                </div>
                                <div class="form-group">
                                    <label>Email <span class="required">*</span></label>
                                    <input type="email" name="email" id="email" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Téléphone <span class="required">*</span></label>
                                <input type="tel" name="telephone" id="telephone" placeholder="+216 XX XXX XXX" required>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-map-marker-alt"></i> Adresse de livraison</h3>
                            <div class="form-group">
                                <label>Adresse <span class="required">*</span></label>
                                <input type="text" name="adresse" id="adresse" placeholder="Numéro, rue, bâtiment" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Ville <span class="required">*</span></label>
                                    <input type="text" name="ville" id="ville" required>
                                </div>
                                <div class="form-group">
                                    <label>Code postal</label>
                                    <input type="text" name="code_postal" id="code_postal" placeholder="Optionnel">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-truck"></i> Mode de livraison</h3>
                            <div class="form-group">
                                <select name="livraison" id="livraison">
                                    <option value="standard">Livraison standard - 12.500 DT (3-5 jours)</option>
                                    <option value="express">Livraison express - 19.900 DT (24-48h)</option>
                                    <option value="retrait">Retrait en magasin - Gratuit</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Notes supplémentaires <span class="optional">(optionnel)</span></label>
                                <textarea name="notes" rows="3" placeholder="Instructions de livraison, etc."></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit" id="submitBtn">
                            <span>Confirmer ma commande</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                        <a href="panier.php" class="back-to-cart">
                            <i class="fas fa-arrow-left"></i> Retour au panier
                        </a>
                    </form>

                    <!-- Résumé commande -->
                    <div class="order-summary">
                        <h3><i class="fas fa-shopping-bag"></i> Récapitulatif</h3>
                        
                        <div class="order-items">
                            <?php foreach($produits_commande as $item): ?>
                            <div class="order-item">
                                <img src="images/<?php echo htmlspecialchars($item['produit']['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['produit']['name']); ?>"
                                     onerror="this.src='https://picsum.photos/id/20/60/60'">
                                <div class="order-item-details">
                                    <div class="order-item-name"><?php echo htmlspecialchars($item['produit']['name']); ?></div>
                                    <div class="order-item-price"><?php echo formatPrice($item['produit']['price']); ?></div>
                                    <div class="order-item-quantity">Quantité : <?php echo $item['quantite']; ?></div>
                                </div>
                                <div class="order-item-total"><?php echo formatPrice($item['sous_total']); ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="summary-row">
                            <span>Sous-total</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Livraison</span>
                            <span><?php echo $frais_livraison > 0 ? formatPrice($frais_livraison) : 'Gratuite'; ?></span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-row total">
                            <span>Total TTC</span>
                            <span><?php echo formatPrice($total_ttc); ?></span>
                        </div>
                        
                        <div style="margin-top: 1rem; padding: 0.75rem; background: #f3f4f6; border-radius: 12px; text-align: center;">
                            <i class="fas fa-lock" style="color: #10b981;"></i>
                            <span style="font-size: 0.8rem; color: #4b5563;">Paiement sécurisé</span>
                        </div>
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
                    <span>My Fashion Shop</span>
                </div>
                <p>Vêtements traditionnels de qualité</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 My Fashion Shop - Tous droits réservés</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('checkoutForm');
        const submitBtn = document.getElementById('submitBtn');
        
        // Validation en temps réel
        const inputs = ['nom', 'email', 'telephone', 'adresse', 'ville'];
        
        inputs.forEach(field => {
            const input = document.getElementById(field);
            if (input) {
                input.addEventListener('input', function() {
                    validateField(field);
                });
                input.addEventListener('blur', function() {
                    validateField(field);
                });
            }
        });
        
        function validateField(field) {
            const input = document.getElementById(field);
            const value = input.value.trim();
            let isValid = true;
            
            switch(field) {
                case 'nom':
                    isValid = value.length >= 2;
                    break;
                case 'email':
                    isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                    break;
                case 'telephone':
                    isValid = value.length >= 8;
                    break;
                case 'adresse':
                    isValid = value.length >= 5;
                    break;
                case 'ville':
                    isValid = value.length >= 2;
                    break;
            }
            
            if (!isValid && value !== '') {
                input.classList.add('error');
            } else {
                input.classList.remove('error');
            }
            
            return isValid;
        }
        
        // Validation du formulaire avant soumission
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            inputs.forEach(field => {
                if (!validateField(field)) {
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir correctement tous les champs obligatoires');
            } else {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement en cours...';
            }
        });
        
        // Mise à jour des frais de livraison
        const livraisonSelect = document.getElementById('livraison');
        if (livraisonSelect) {
            livraisonSelect.addEventListener('change', function() {
                // Optionnel : mettre à jour l'affichage des frais
                console.log('Mode de livraison changé');
            });
        }
    });
    </script>
</body>
</html>
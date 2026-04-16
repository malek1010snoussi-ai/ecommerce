<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est admin
if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Récupérer tous les produits
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dbech Store</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .btn-add {
            background: #667eea;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
        }
        .products-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .products-table th {
            background: #f3f4f6;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }
        .products-table td {
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }
        .btn-edit, .btn-delete {
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            text-decoration: none;
            margin: 0 0.25rem;
        }
        .btn-edit {
            background: #10b981;
            color: white;
        }
        .btn-delete {
            background: #ef4444;
            color: white;
        }
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo-area">
                <a href="../index.php" class="logo">
                    <i class="fas fa-tshirt"></i>
                    <span>My Fashion<span class="logo-light">Store</span></span>
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="add_product.php">Ajouter produit</a></li>
                    <li><a href="../logout.php">Déconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>📊 Tableau de bord</h1>
            <a href="add_product.php" class="btn-add">+ Ajouter un produit</a>
        </div>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="alert-success">
                ✅ Action effectuée avec succès !
            </div>
        <?php endif; ?>
        
        <table class="products-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($products)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 3rem;">
                            Aucun produit. <a href="add_product.php">Ajoutez votre premier produit</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach($products as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td>
                            <?php if($p['image'] && file_exists('../images/' . $p['image'])): ?>
                                <img src="../images/<?php echo htmlspecialchars($p['image']); ?>" class="product-image">
                            <?php else: ?>
                                <span style="color:#999">Pas d'image</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo ucfirst($p['category']); ?></td>
                        <td><?php echo number_format($p['price'], 3); ?> DT</td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn-edit">Modifier</a>
                            <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn-delete" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
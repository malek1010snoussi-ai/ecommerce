<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est admin
if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = $_POST['category'];
    $image = $product['image'];
    
    // Gestion de la nouvelle image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            // Supprimer l'ancienne image
            if ($image && file_exists('../images/' . $image)) {
                unlink('../images/' . $image);
            }
            
            $image = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
            move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $image);
        } else {
            $error = 'Format d\'image non supporté';
        }
    }
    
    if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, image = ?, category = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $image, $category, $id])) {
            $success = 'Produit modifié avec succès !';
            header("refresh:2;url=dashboard.php");
        } else {
            $error = 'Erreur lors de la modification';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier produit - Admin Dbech</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        input, textarea, select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .current-image {
            margin: 1rem 0;
            padding: 1rem;
            background: #f3f4f6;
            border-radius: 8px;
            text-align: center;
        }
        .current-image img {
            max-width: 150px;
            border-radius: 8px;
        }
        button {
            background: #667eea;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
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
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="add_product.php">Ajouter produit</a></li>
                    <li><a href="../logout.php">Déconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <h1>✏️ Modifier le produit</h1>
        
        <?php if($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nom du produit</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Prix (DT)</label>
                <input type="number" step="0.001" name="price" value="<?php echo $product['price']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Catégorie</label>
                <select name="category" required>
                    <option value="homme" <?php echo $product['category'] == 'homme' ? 'selected' : ''; ?>>Homme</option>
                    <option value="femme" <?php echo $product['category'] == 'femme' ? 'selected' : ''; ?>>Femme</option>
                    <option value="enfant" <?php echo $product['category'] == 'enfant' ? 'selected' : ''; ?>>Enfant</option>
                </select>
            </div>
            
            <div class="current-image">
                <p>Image actuelle :</p>
                <img src="../images/<?php echo $product['image']; ?>" alt="Image actuelle">
            </div>
            
            <div class="form-group">
                <label>Nouvelle image (optionnel)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            
            <button type="submit">Enregistrer les modifications</button>
            <a href="dashboard.php" style="margin-left: 1rem;">Annuler</a>
        </form>
    </div>
</body>
</html>
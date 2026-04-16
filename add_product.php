<?php
require_once '../config.php';
require_once '../includes/functions.php';

// Vérifier si l'utilisateur est admin
if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $category = $_POST['category'];
    
    // Validation
    if (empty($name) || empty($description) || empty($price) || empty($category)) {
        $error = 'Tous les champs sont obligatoires';
    } else {
        // Gestion de l'image
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                // Créer le dossier images s'il n'existe pas
                if (!is_dir('../images')) {
                    mkdir('../images', 0777, true);
                }
                
                $image = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
                $destination = '../images/' . $image;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    // Image uploadée avec succès
                } else {
                    $error = 'Erreur lors de l\'upload de l\'image';
                }
            } else {
                $error = 'Format d\'image non supporté. Utilisez JPG, PNG ou GIF';
            }
        } else {
            $error = 'Veuillez sélectionner une image';
        }
        
        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$name, $description, $price, $image, $category])) {
                    $success = 'Produit ajouté avec succès !';
                    // Rediriger après 2 secondes
                    header("refresh:2;url=dashboard.php");
                } else {
                    $error = 'Erreur lors de l\'ajout du produit';
                }
            } catch(PDOException $e) {
                $error = 'Erreur base de données : ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit - Admin Dbech</title>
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
            color: #333;
        }
        input, textarea, select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }
        button {
            background: #667eea;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
        }
        button:hover {
            background: #5a67d8;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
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
                    <span>My Fashion <span class="logo-light">Store</span></span>
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="add_product.php" class="active">Ajouter produit</a></li>
                    <li><a href="../logout.php">Déconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <h1>➕ Ajouter un produit</h1>
        
        <?php if($error): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nom du produit *</label>
                <input type="text" name="name" required>
            </div>
            
            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="5" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Prix (DT) *</label>
                <input type="number" step="0.001" name="price" required>
            </div>
            
            <div class="form-group">
                <label>Catégorie *</label>
                <select name="category" required>
                    <option value="">Sélectionner une catégorie</option>
                    <option value="homme">Homme</option>
                    <option value="femme">Femme</option>
                    <option value="enfant">Enfant</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Image *</label>
                <input type="file" name="image" accept="image/*" required>
                <small style="color: #666;">Formats acceptés : JPG, PNG, GIF. Taille max : 2MB</small>
            </div>
            
            <button type="submit">Ajouter le produit</button>
            <a href="dashboard.php" style="margin-left: 1rem; color: #666;">Annuler</a>
        </form>
    </div>
</body>
</html>
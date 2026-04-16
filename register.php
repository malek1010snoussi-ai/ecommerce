<?php
require_once 'config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
$form_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $form_data = ['name' => $name, 'email' => $email];
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Tous les champs obligatoires doivent être remplis';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez entrer une adresse email valide';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } elseif ($password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas';
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = 'Cet email est déjà utilisé. Veuillez vous connecter.';
        } else {
            // Créer le compte (sans le champ phone)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashed_password, $role])) {
                $success = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
                $form_data = [];
                
                // Rediriger vers login après 2 secondes
                header("refresh:2;url=login.php");
            } else {
                $error = 'Erreur lors de l\'inscription. Veuillez réessayer.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Inscription - My Fashion Store</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page register-page">
    <div class="auth-container">
        <div class="auth-card register-card">
            <!-- Logo & Brand -->
            <div class="auth-header">
                <div class="logo-wrapper">
                    <i class="fas fa-user-plus logo-icon"></i>
                </div>
                <h1 class="brand-name">My Fashion <span>Store</span></h1>
                <p class="brand-tagline">Rejoignez notre communauté</p>
            </div>

            <!-- Title -->
            <div class="auth-title">
                <h2>Inscription</h2>
                <p>Créez votre compte en quelques secondes</p>
            </div>

            <!-- Error / Success Messages -->
            <?php if($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" class="auth-form" id="registerForm" novalidate>
                <!-- Nom complet -->
                <div class="form-group">
                    <label for="name">
                        <i class="fas fa-user"></i>
                        <span>Nom complet</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="text" id="name" name="name" 
                               placeholder="Jean Dupont" 
                               value="<?php echo htmlspecialchars($form_data['name'] ?? ''); ?>"
                               required autocomplete="name">
                        <i class="fas fa-check-circle input-validation" style="display: none;"></i>
                    </div>
                    <div class="input-hint">Entrez votre nom et prénom</div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        <span>Adresse email</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="email" id="email" name="email" 
                               placeholder="exemple@email.com" 
                               value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                               required autocomplete="email">
                        <i class="fas fa-check-circle input-validation" style="display: none;"></i>
                    </div>
                    <div class="input-hint">Utilisé pour vous connecter et recevoir vos commandes</div>
                </div>

                <!-- Mot de passe -->
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        <span>Mot de passe</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" 
                               placeholder="••••••••" 
                               required autocomplete="new-password">
                        <button type="button" class="toggle-password" aria-label="Afficher le mot de passe">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                    <div class="input-hint password-hint">
                        <i class="fas fa-info-circle"></i>
                        Minimum 6 caractères
                    </div>
                </div>

                <!-- Confirmation mot de passe -->
                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i>
                        <span>Confirmer le mot de passe</span>
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <input type="password" id="confirm_password" name="confirm_password" 
                               placeholder="••••••••" 
                               required autocomplete="new-password">
                        <button type="button" class="toggle-password" aria-label="Afficher le mot de passe">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                    <div class="input-hint" id="passwordMatchHint"></div>
                </div>

                <!-- Password Strength Meter -->
                <div class="password-strength">
                    <div class="strength-meter">
                        <div class="strength-bar"></div>
                    </div>
                    <div class="strength-text"></div>
                </div>

                <!-- Terms & Conditions -->
                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="terms" name="terms" required>
                        <span class="checkmark"></span>
                        <span class="checkbox-text">
                            J'accepte les 
                            <a href="#" class="terms-link">conditions générales</a>
                            et la 
                            <a href="#" class="terms-link">politique de confidentialité</a>
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span>Créer mon compte</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </form>

            <!-- Login Link -->
            <div class="auth-footer">
                <p>Déjà un compte ? 
                    <a href="login.php" class="register-link">Se connecter</a>
                </p>
            </div>

            <!-- Benefits Section -->
            <div class="benefits-section">
                <p class="benefits-title">
                    <i class="fas fa-gift"></i>
                    En créant un compte, vous bénéficiez :
                </p>
                <div class="benefits-grid">
                    <div class="benefit-item">
                        <i class="fas fa-truck"></i>
                        <span>Suivi de commande</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-heart"></i>
                        <span>Liste de favoris</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-tag"></i>
                        <span>Offres exclusives</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-history"></i>
                        <span>Historique d'achats</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative Elements -->
        <div class="auth-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-circle circle-3"></div>
            <div class="decoration-circle circle-4"></div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
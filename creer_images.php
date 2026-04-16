<?php
// Créer le dossier images s'il n'existe pas
if (!is_dir('images')) {
    mkdir('images', 0777, true);
    echo "Dossier 'images' créé<br>";
}

// Vérifier si GD est installé
if (!extension_loaded('gd')) {
    die("L'extension GD n'est pas activée. Activez-la dans php.ini");
}

// Liste des images à créer
$produits = [
    'chemise.jpg' => 'Chemise Homme',
    'robe.jpg' => 'Robe Femme',
    'gandoura.jpg' => 'Gandoura',
    'burnous.jpg' => 'Burnous',
    'foulard.jpg' => 'Foulard',
    'robe_enfant.jpg' => 'Robe Enfant',
    'chemise_enfant.jpg' => 'Chemise Enfant'
];

// Couleurs différentes pour chaque produit
$couleurs = [
    '#3498db', '#e74c3c', '#2ecc71', 
    '#f39c12', '#9b59b6', '#e84393', '#1abc9c'
];

$i = 0;
foreach($produits as $fichier => $texte) {
    // Créer une image
    $img = imagecreatetruecolor(400, 400);
    
    // Couleur de fond
    $couleur = $couleurs[$i % count($couleurs)];
    $r = hexdec(substr($couleur, 1, 2));
    $g = hexdec(substr($couleur, 3, 2));
    $b = hexdec(substr($couleur, 5, 2));
    
    $bg = imagecolorallocate($img, $r, $g, $b);
    $white = imagecolorallocate($img, 255, 255, 255);
    $black = imagecolorallocate($img, 0, 0, 0);
    
    // Remplir le fond
    imagefilledrectangle($img, 0, 0, 400, 400, $bg);
    
    // Ajouter un cadre blanc
    imagerectangle($img, 10, 10, 390, 390, $white);
    imagerectangle($img, 15, 15, 385, 385, $white);
    
    // Ajouter le texte
    $textY = 180;
    imagestring($img, 5, 130, $textY, $texte, $white);
    imagestring($img, 4, 170, $textY + 30, "Dbech", $white);
    
    // Sauvegarder
    imagejpeg($img, 'images/' . $fichier, 90);
    imagedestroy($img);
    
    echo "✓ Image créée : $fichier<br>";
    $i++;
}

echo "<br><strong style='color:green'>✅ Toutes les images sont prêtes !</strong><br>";
echo "<a href='index.php'>🏠 Accéder à la boutique</a><br>";
echo "<a href='admin/dashboard.php'>🔧 Accès admin</a>";
?>
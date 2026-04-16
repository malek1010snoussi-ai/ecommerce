<?php
echo "<h1>Vérification des permissions</h1>";

$images_dir = __DIR__ . '/images';

if (!is_dir($images_dir)) {
    echo "❌ Le dossier 'images' n'existe pas. Création...<br>";
    mkdir($images_dir, 0777, true);
    echo "✅ Dossier 'images' créé<br>";
}

if (is_writable($images_dir)) {
    echo "✅ Le dossier 'images' est accessible en écriture<br>";
} else {
    echo "❌ Le dossier 'images' n'est pas accessible en écriture<br>";
    echo "Solution : Donnez les permissions d'écriture au dossier<br>";
}

// Tester l'upload
echo "<h2>Test d'upload</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_image'])) {
    $file = $_FILES['test_image'];
    $destination = $images_dir . '/test_' . time() . '.jpg';
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        echo "✅ Upload réussi !<br>";
        echo "<img src='images/" . basename($destination) . "' width='100'><br>";
    } else {
        echo "❌ Échec de l'upload<br>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit">Tester l'upload</button>
</form>
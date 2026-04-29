<?php
echo "<h2>Diagnostic des chemins d'images</h2>";

// 1. Affiche le dossier actuel
echo "<p><strong>Dossier actuel :</strong> " . __DIR__ . "</p>";

// 2. Vérifie si le dossier images/chambres existe
$dossier = __DIR__ . "/images/chambres";
if(is_dir($dossier)) {
    echo "<p style='color:green'>✓ Dossier 'images/chambres' trouvé</p>";
    
    // Liste les fichiers dans le dossier
    echo "<p><strong>Fichiers trouvés :</strong></p>";
    $fichiers = scandir($dossier);
    echo "<ul>";
    foreach($fichiers as $fichier) {
        if($fichier != '.' && $fichier != '..') {
            echo "<li>📷 " . $fichier . "</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>✗ Dossier 'images/chambres' NON trouvé !</p>";
    echo "<p>Crée le dossier : <strong>" . $dossier . "</strong></p>";
}

// 3. Test d'affichage d'une image
echo "<h3>Test d'affichage :</h3>";
echo "<img src='images/chambres/OK.jpg' alt='Test OK.jpg' style='max-width:300px; border:1px solid #ccc;' onerror=\"this.style.border='2px solid red'; this.alt='Image NON trouvée!'\">";
echo "<p>Chemin testé : <code>images/chambres/OK.jpg</code></p>";

// 4. Solution alternative avec chemin absolu
echo "<hr>";
echo "<h3>Solution alternative (chemin absolu) :</h3>";
echo "<img src='/hotel/images/chambres/OK.jpg' alt='Test chemin absolu' style='max-width:300px;' onerror=\"this.alt='Pas trouvé non plus'\">";
echo "<p>Chemin testé : <code>/hotel/images/chambres/OK.jpg</code></p>";
?>
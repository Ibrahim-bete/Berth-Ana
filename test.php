<?php
// test.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Test PHPMailer depuis le dossier bai</h2>";

// Inclure PHPMailer (même chemin que votre formulaire)
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';

echo "1. Inclusion des fichiers... ";
if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "<span style='color:green'>✓ OK</span><br>";
} else {
    echo "<span style='color:red'>✗ Échec</span><br>";
}

echo "2. Création de l'objet... ";
try {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    echo "<span style='color:green'>✓ OK</span><br>";
    
    echo "3. Test configuration SMTP... ";
    $mail->isSMTP();
    echo "<span style='color:green'>✓ OK</span><br>";
    
} catch (Exception $e) {
    echo "<span style='color:red'>✗ " . $e->getMessage() . "</span><br>";
}

echo "<hr>";
echo "<strong>Informations :</strong><br>";
echo "Dossier courant : " . __DIR__ . "<br>";
echo "Fichier : " . __FILE__ . "<br>";

// Vérifier si les fichiers existent
echo "<br><strong>Vérification des fichiers :</strong><br>";
$files = [
    '/../PHPMailer/src/PHPMailer.php',
    '/../PHPMailer/src/SMTP.php',
    '/../PHPMailer/src/Exception.php'
];

foreach ($files as $file) {
    $path = __DIR__ . $file;
    if (file_exists($path)) {
        echo "✓ " . $file . " → <span style='color:green'>Trouvé</span><br>";
    } else {
        echo "✗ " . $file . " → <span style='color:red'>Manquant</span><br>";
        echo "&nbsp;&nbsp;&nbsp;Chemin recherché : " . $path . "<br>";
    }
}
?>
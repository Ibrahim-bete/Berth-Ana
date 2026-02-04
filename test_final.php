<?php
// test_final.php - Test complet
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

echo "<h2>Test final de configuration Gmail</h2>";

// Test 1: Vérification PHPMailer
echo "<h3>1. Vérification PHPMailer</h3>";
if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo "✅ PHPMailer est chargé<br>";
} else {
    echo "❌ PHPMailer NON chargé<br>";
    exit;
}

// Test 2: Configuration
echo "<h3>2. Test de configuration</h3>";
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'betejunior4@gmail.com';
    $mail->Password = 'mwch efnw qtnc kspa';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ];
    
    echo "✅ Configuration SMTP OK<br>";
    
    // Test 3: Connexion
    echo "<h3>3. Test de connexion SMTP</h3>";
    if ($mail->smtpConnect()) {
        echo "✅ Connexion SMTP réussie<br>";
        $mail->smtpClose();
    } else {
        echo "❌ Échec de connexion SMTP<br>";
    }
    
    // Test 4: Envoi test
    echo "<h3>4. Test d'envoi d'email</h3>";
    $mail->setFrom('betejunior4@gmail.com', 'Berth-Ana Test');
    $mail->addAddress('betejunior4@gmail.com');
    $mail->Subject = 'Test de configuration - ' . date('H:i:s');
    $mail->Body = 'Ceci est un test de votre configuration Gmail SMTP.';
    
    if ($mail->send()) {
        echo "<div style='background:green;color:white;padding:15px;'>";
        echo "✅ EMAIL ENVOYÉ AVEC SUCCÈS !<br>";
        echo "Vérifiez votre boîte Gmail : betejunior4@gmail.com";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background:red;color:white;padding:15px;'>";
    echo "❌ ERREUR : " . $e->getMessage() . "<br>";
    echo "Détails : " . $mail->ErrorInfo;
    echo "</div>";
    
    echo "<h3>Solutions possibles :</h3>";
    echo "1. Vérifiez que le mot de passe d'application est correct<br>";
    echo "2. Essayez avec le port 465 :<br>";
    echo "   - Changez Port à 465<br>";
    echo "   - Changez SMTPSecure à PHPMailer::ENCRYPTION_SMTPS<br>";
    echo "3. Vérifiez que XAMPP a accès à internet<br>";
    echo "4. Désactivez temporairement votre firewall<br>";
}

// Afficher la configuration
echo "<hr><h3>Configuration utilisée :</h3>";
echo "<pre>";
echo "Host: smtp.gmail.com\n";
echo "Port: 587\n";
echo "Username: betejunior4@gmail.com\n";
echo "Password length: " . strlen('mwch efnw qtnc kspa') . " caractères\n";
echo "SMTPSecure: STARTTLS\n";
echo "PHP Version: " . phpversion() . "\n";
echo "Script: " . __FILE__ . "\n";
echo "</pre>";
?>
<?php
// test_debug.php - Activez les erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

echo "<h2>Test de débogage Gmail SMTP</h2>";

$mail = new PHPMailer(true);

try {
    // Configuration
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'betejunior4@gmail.com';
    $mail->Password = 'mwch efnw qtnc kspa'; // Votre mot de passe
    
    // Options SSL importantes pour XAMPP
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
    
    // Activer le débogage
    $mail->SMTPDebug = 3; // Niveau de débogage maximal
    $mail->Debugoutput = function($str, $level) {
        echo "Niveau $level: $str<br>";
    };
    
    // Expéditeur/destinataire
    $mail->setFrom('betejunior4@gmail.com', 'Test Berth-Ana');
    $mail->addAddress('betejunior4@gmail.com');
    
    // Contenu
    $mail->isHTML(false);
    $mail->Subject = 'Test de débogage';
    $mail->Body = 'Test de connexion SMTP';
    
    echo "Tentative d'envoi...<br><hr>";
    
    if ($mail->send()) {
        echo "<div style='background:green;color:white;padding:10px;'>✅ Email envoyé avec succès!</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background:red;color:white;padding:10px;'>❌ ERREUR: " . $e->getMessage() . "</div>";
    echo "<div style='background:#f0f0f0;padding:10px;'><pre>";
    echo "Détails:\n";
    echo "Username: " . $mail->Username . "\n";
    echo "Password length: " . strlen($mail->Password) . " caractères\n";
    echo "Erreur complète: " . $mail->ErrorInfo;
    echo "</pre></div>";
}
?>
<?php
// send_contactxhover.php
header('Content-Type: application/json; charset=utf-8');

// Configuration pour XHOVER
$json_filename = 'contacts_xhover.json'; // Fichier JSON spécifique à XHOVER
$recipient_email = 'xhover@solutions-tech.com'; // Email pour XHOVER
$subject_prefix = 'Demande XHOVER';

// Fonction pour nettoyer les données
function clean_input($data) {
    if (empty($data)) return '';
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Fonction pour valider l'email
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Fonction pour valider le téléphone
function is_valid_phone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return preg_match('/^(?:\+237|237)?[6-9][0-9]{8}$/', $phone);
}

// Fonction pour envoyer l'email
function send_email($data) {
    global $recipient_email, $subject_prefix;
    
    $subject = $subject_prefix . " - " . $data['nom'] . " " . $data['prenom'];
    
    $message_html = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #000, #1a1a1a); color: #f5c400; padding: 15px; border-radius: 5px; text-align: center; }
            .content { background: #f9f9f9; padding: 20px; border-radius: 5px; margin-top: 15px; }
            .info-item { margin: 10px 0; padding: 8px; background: #fff; border-left: 4px solid #f5c400; }
            .footer { margin-top: 20px; padding-top: 15px; border-top: 1px solid #ddd; font-size: 12px; color: #666; text-align: center; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>🚁 NOUVELLE DEMANDE XHOVER</h2>
                <p>Date: " . $data['date'] . "</p>
            </div>
            
            <div class='content'>
                <h3>👤 Informations client</h3>
                <div class='info-item'><strong>Nom:</strong> " . $data['nom'] . "</div>
                <div class='info-item'><strong>Prénom:</strong> " . $data['prenom'] . "</div>
                <div class='info-item'><strong>Email:</strong> " . $data['email'] . "</div>
                <div class='info-item'><strong>Téléphone:</strong> " . $data['telephone'] . "</div>
                <div class='info-item'><strong>Ville:</strong> " . $data['ville'] . "</div>
                <div class='info-item'><strong>Pays:</strong> " . $data['pays'] . "</div>
                
                <h3>📝 Message</h3>
                <div class='info-item'>
                    " . nl2br($data['message']) . "
                </div>
                
                <h3>🚁 Produit</h3>
                <div class='info-item'>
                    <strong>Drone Professionnel XHOVER</strong>
                </div>
            </div>
            
            <div class='footer'>
                <p>IP: " . $data['ip'] . "</p>
                <p>Cet email a été envoyé depuis le formulaire de contact XHOVER</p>
                <p>© " . date('Y') . " Berth-Ana Incorporation</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "From: " . $data['email'] . "\r\n";
    $headers .= "Reply-To: " . $data['email'] . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=utf-8\r\n";
    
    return mail($recipient_email, '=?UTF-8?B?' . base64_encode($subject) . '?=', $message_html, $headers);
}

// Vérifier la méthode HTTP
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Initialiser la réponse
$response = ['success' => false, 'message' => ''];

try {
    // Récupérer et nettoyer les données
    $nom = clean_input($_POST['nom'] ?? '');
    $prenom = clean_input($_POST['prenom'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $telephone = clean_input($_POST['telephone'] ?? '');
    $ville = clean_input($_POST['ville'] ?? '');
    $pays = clean_input($_POST['pays'] ?? 'Cameroun');
    $message = clean_input($_POST['message'] ?? '');
    $produit = clean_input($_POST['produit'] ?? 'XHOVER');
    
    // Validation
    $errors = [];
    if (empty($nom)) $errors[] = 'Le nom est obligatoire.';
    if (empty($prenom)) $errors[] = 'Le prénom est obligatoire.';
    if (empty($email)) $errors[] = 'L\'email est obligatoire.';
    
    if (!empty($email) && !is_valid_email($email)) {
        $errors[] = 'Email invalide.';
    }
    
    if (!empty($telephone) && !is_valid_phone($telephone)) {
        $errors[] = 'Numéro de téléphone invalide.';
    }
    
    if (!empty($errors)) throw new Exception(implode(' ', $errors));
    
    // Préparer les données
    $contact_data = [
        'id' => uniqid('xh_', true),
        'date' => date('Y-m-d H:i:s'),
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'telephone' => $telephone,
        'ville' => $ville,
        'pays' => $pays,
        'message' => $message,
        'produit' => $produit,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];
    
    // Sauvegarder dans le fichier JSON spécifique à XHOVER
    $all_contacts = [];
    if (file_exists($json_filename)) {
        $file_content = file_get_contents($json_filename);
        if (substr($file_content, 0, 3) == "\xEF\xBB\xBF") {
            $file_content = substr($file_content, 3);
        }
        $all_contacts = json_decode($file_content, true) ?? [];
    }
    
    $all_contacts[] = $contact_data;
    
    $json_saved = file_put_contents(
        $json_filename, 
        json_encode($all_contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    
    // Envoyer l'email
    $email_sent = send_email($contact_data);
    
    if ($json_saved) {
        $response['success'] = true;
        $response['message'] = 'Votre demande XHOVER a été enregistrée avec succès !';
    } else {
        throw new Exception('Erreur lors de l\'enregistrement.');
    }
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);
?>
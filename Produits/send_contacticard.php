<?php
// Empêcher tout affichage avant le JSON
ob_start();

// Désactiver l'affichage direct des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 0);

// Fonction pour capturer les erreurs et les retourner en JSON
function handleError($errno, $errstr, $errfile, $errline) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Erreur PHP: $errstr"
    ]);
    exit;
}
set_error_handler('handleError');

// On indique au navigateur qu'on répond en format JSON
header('Content-Type: application/json; charset=utf-8');

// Vider le buffer au cas où
ob_clean();

try {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        throw new Exception('Méthode non autorisée. Utilisez POST.');
    }
    
    // 1. Récupération des données
    $nom       = isset($_POST['nom']) ? htmlspecialchars(trim($_POST['nom'])) : '';
    $prenom    = isset($_POST['prenom']) ? htmlspecialchars(trim($_POST['prenom'])) : '';
    $email     = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $telephone = isset($_POST['telephone']) ? htmlspecialchars(trim($_POST['telephone'])) : '';
    $ville     = isset($_POST['ville']) ? htmlspecialchars(trim($_POST['ville'])) : '';
    $pays      = isset($_POST['pays']) ? htmlspecialchars(trim($_POST['pays'])) : '';
    $produit   = isset($_POST['produit']) ? htmlspecialchars(trim($_POST['produit'])) : '';
    $objet     = isset($_POST['objet']) ? htmlspecialchars(trim($_POST['objet'])) : 'Contact';
    $message   = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Validation
    if (empty($email) || empty($message)) {
        throw new Exception('L\'email et le message sont obligatoires.');
    }

    // Vérification email valide
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Adresse email invalide.');
    }

    // 2. Définir le dossier et le fichier
    $dossier = __DIR__ . '/contacts_data';
    $fichierJson = $dossier . '/contacts_icard.json';

    // 3. Créer le dossier s'il n'existe pas
    if (!file_exists($dossier)) {
        if (!@mkdir($dossier, 0755, true)) {
            throw new Exception("Impossible de créer le dossier contacts_data.");
        }
    }

    // 4. Vérifier les permissions du dossier
    if (!is_writable($dossier)) {
        throw new Exception("Le dossier contacts_data n'est pas accessible en écriture.");
    }

    // 5. Préparation des données à sauvegarder
    $nouveauContact = array(
        'id' => uniqid('icard_', true),
        'date' => date('Y-m-d H:i:s'),
        'produit' => $produit,
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'telephone' => $telephone,
        'ville' => $ville,
        'pays' => $pays,
        'objet' => $objet,
        'message' => $message
    );

    // 6. Lecture du fichier existant (s'il existe)
    $contacts = array();
    if (file_exists($fichierJson)) {
        $contenu = @file_get_contents($fichierJson);
        if ($contenu !== false) {
            $decoded = json_decode($contenu, true);
            if (is_array($decoded)) {
                $contacts = $decoded;
            }
        }
    }

    // 7. Ajout du nouveau contact
    $contacts[] = $nouveauContact;

    // 8. Sauvegarde dans le fichier JSON
    $jsonData = json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($jsonData === false) {
        throw new Exception("Erreur lors de l'encodage JSON: " . json_last_error_msg());
    }
    
    $resultat = @file_put_contents($fichierJson, $jsonData, LOCK_EX);
    if ($resultat === false) {
        throw new Exception("Impossible d'écrire dans le fichier JSON.");
    }

    // Réponse succès
    $response = array(
        'success' => true, 
        'message' => 'Votre demande a bien été enregistrée ! Nous vous contacterons bientôt.',
        'contact_id' => $nouveauContact['id']
    );
    
    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(array(
        'success' => false, 
        'message' => $e->getMessage()
    ));
}

// Nettoyer le buffer de sortie
ob_end_flush();

// NE RIEN ÉCRIRE AVANT CE TAG PHP
ob_clean(); // Nettoyer tout buffer de sortie

header('Content-Type: application/json; charset=utf-8');

// Votre code ici...

echo json_encode($response);
exit(); // Terminer proprement
?>
```


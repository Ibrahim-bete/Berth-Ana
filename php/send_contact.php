<?php
// On indique au navigateur qu'on répond en format JSON
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Récupération des données
    $nom       = isset($_POST['nom']) ? htmlspecialchars(trim($_POST['nom'])) : '';
    $prenom    = isset($_POST['prenom']) ? htmlspecialchars(trim($_POST['prenom'])) : '';
    $email     = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $telephone = isset($_POST['telephone']) ? htmlspecialchars(trim($_POST['telephone'])) : '';
    $produit   = isset($_POST['produit']) ? htmlspecialchars(trim($_POST['produit'])) : '';  // ← AJOUT DU CHAMP PRODUIT
    $ville     = isset($_POST['ville']) ? htmlspecialchars(trim($_POST['ville'])) : '';
    $pays      = isset($_POST['pays']) ? htmlspecialchars(trim($_POST['pays'])) : '';
    $objet     = isset($_POST['objet']) ? htmlspecialchars(trim($_POST['objet'])) : 'Contact';
    $message   = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Validation
    if (empty($email) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'L\'email et le message sont obligatoires.']);
        exit;
    }

    // Vérification email valide
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Adresse email invalide.']);
        exit;
    }

    // Vérification produit sélectionné (optionnel mais recommandé)
    if (empty($produit)) {
        echo json_encode(['success' => false, 'message' => 'Veuillez sélectionner un produit.']);
        exit;
    }

    try {
        // 2. Définir le dossier et le fichier
        $dossier = __DIR__ . '/contacts_data';
        $fichierJson = $dossier . '/contacts.json';

        // 3. Créer le dossier s'il n'existe pas
        if (!file_exists($dossier)) {
            if (!mkdir($dossier, 0755, true)) {
                throw new Exception("Impossible de créer le dossier contacts_data.");
            }
        }

        // 4. Vérifier les permissions du dossier
        if (!is_writable($dossier)) {
            throw new Exception("Le dossier contacts_data n'est pas accessible en écriture. Permissions actuelles : " . substr(sprintf('%o', fileperms($dossier)), -4));
        }

        // 5. Préparation des données à sauvegarder
        $nouveauContact = [
            'id' => uniqid('contact_', true),
            'date' => date('Y-m-d H:i:s'),
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'produit' => $produit,  // ← AJOUT DU PRODUIT DANS LES DONNÉES SAUVEGARDÉES
            'ville' => $ville,
            'pays' => $pays,
            'objet' => $objet,
            'message' => $message
        ];

        // 6. Lecture du fichier existant (s'il existe)
        $contacts = [];
        if (file_exists($fichierJson)) {
            $contenu = file_get_contents($fichierJson);
            $contacts = json_decode($contenu, true);
            
            if (!is_array($contacts)) {
                $contacts = [];
            }
        }

        // 7. Ajout du nouveau contact
        $contacts[] = $nouveauContact;

        // 8. Sauvegarde dans le fichier JSON
        $resultat = file_put_contents(
            $fichierJson, 
            json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX  // Verrouillage pour éviter les conflits
        );

        if ($resultat === false) {
            throw new Exception("Impossible d'écrire dans le fichier JSON. Vérifiez les permissions.");
        }

        // Réponse succès
        echo json_encode([
            'success' => true, 
            'message' => 'Votre message a bien été reçu par Berth-Ana !',
            'contact_id' => $nouveauContact['id'],
            'debug' => [
                'fichier' => $fichierJson,
                'permissions_dossier' => substr(sprintf('%o', fileperms($dossier)), -4),
                'produit_enregistre' => $produit  // ← CONFIRMATION DU PRODUIT DANS LA RÉPONSE
            ]
        ]);

    } catch (Exception $e) {
        echo json_encode([
            'success' => false, 
            'message' => "Erreur: " . $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Accès direct non autorisé.']);
}
?>
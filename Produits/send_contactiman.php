<?php
// send_contactiman.php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $data = [
        'date' => date('Y-m-d H:i:s'),
        'nom' => $_POST['nom'] ?? '',
        'prenom' => $_POST['prenom'] ?? '',
        'email' => $_POST['email'] ?? '',
        'telephone' => $_POST['telephone'] ?? '',
        'ville' => $_POST['ville'] ?? '',
        'pays' => $_POST['pays'] ?? '',
        'message' => $_POST['message'] ?? '',
        'produit' => $_POST['produit'] ?? 'IMAN'
    ];
    
    // Charger les données existantes
    $filename = 'contacts.json';
    $contacts = [];
    
    if (file_exists($filename)) {
        $jsonContent = file_get_contents($filename);
        $contacts = json_decode($jsonContent, true) ?? [];
    }
    
    // Ajouter la nouvelle entrée
    $contacts[] = $data;
    
    // Sauvegarder dans le fichier JSON
    if (file_put_contents($filename, json_encode($contacts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
        echo json_encode([
            'success' => true,
            'message' => 'Votre message a été enregistré avec succès!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de l\'enregistrement des données.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ]);
}
?>
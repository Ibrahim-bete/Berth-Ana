<?php
// Configuration connexion SQLite
define('DB_PATH', __DIR__ . '/../data/contact.db');

// Créer le dossier data s'il n'existe pas
if (!is_dir(__DIR__ . '/../data')) {
    mkdir(__DIR__ . '/../data', 0755, true);
}

// Connexion à la BD SQLite
try {
    $db = new PDO('sqlite:' . DB_PATH);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur connexion BD: ' . $e->getMessage());
}

// Créer la table si elle n'existe pas
$db->exec("
    CREATE TABLE IF NOT EXISTS contacts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        prenom TEXT NOT NULL,
        email TEXT NOT NULL,
        telephone TEXT,
        ville TEXT,
        pays TEXT,
        objet TEXT NOT NULL,
        message TEXT NOT NULL,
        date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");
?>
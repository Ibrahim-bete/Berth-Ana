<?php
// Configuration globale pour les emails
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'betejunior4@gmail.com');
define('MAIL_PASSWORD', 'your_app_password_here'); // À remplacer par ton mot de passe d'application
define('MAIL_FROM', 'betejunior4@gmail.com');
define('MAIL_FROM_NAME', 'Berth-Ana - Formulaire de Contact');

// Le destinataire (email de l'entreprise)
define('COMPANY_EMAIL', 'betejunior4@gmail.com');
define('COMPANY_NAME', 'Berth-Ana Incorporation');

// Database
define('DB_PATH', __DIR__ . '/../data/contact.db');
?>
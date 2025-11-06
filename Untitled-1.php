<?php
// =======================================================
// PARAMÈTRES ET SÉCURITÉ
// =======================================================

// --- PARAMÈTRES DE BASE DE DONNÉES (POUR XAMPP PAR DÉFAUT) ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); 
define('DB_NAME', 'location_voitures');

// --- CONFIGURATION WHATSAPP & EMAIL (VOS COORDONNÉES) ---
define('WHATSAPP_API_URL', 'https://api.whatsapp-provider.com/v1/messages'); 
define('WHATSAPP_API_TOKEN', 'VOTRE_TOKEN_API_SECRET_ICI'); 
// Votre numéro WhatsApp au format international (212 pour le Maroc)
define('WHATSAPP_SENDER_ID', '212649636628'); 
// Votre email de réception des messages
define('CONTACT_EMAIL', 'Khalile410@gmail.com');

// --- CONSTANTES DE DEVISE & PAYS ---
define('DEVISE', 'DH'); // Dirham Marocain
define('CODE_PAYS_TELEPHONE', '212'); // Code pays Maroc

// --- CONNEXION PDO SÉCURISÉE ---
try {
    $bdd = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bdd->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); 
} catch (PDOException $e) {
    error_log('Erreur fatale de connexion à la base de données : ' . $e->getMessage()); 
    http_response_code(500); 
    die('Une erreur est survenue sur nos serveurs. Veuillez réessayer plus tard.');
}

// =======================================================
// FONCTIONS PROFESSIONNELLES
// =======================================================

/**
 * Nettoie et échappe les entrées utilisateurs.
 */
function sanitize_input($data) {
    if (!is_string($data)) return $data;
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8'); 
    return $data;
}

/**
 * Simule l'envoi d'un message de confirmation via WhatsApp.
 */
function send_whatsapp_confirmation($recipient, $client_name, $reservation_details) {
    if (empty(WHATSAPP_API_TOKEN) || !defined('WHATSAPP_API_TOKEN')) {
        error_log("API WHATSAPP non configurée. Envoi ignoré.");
        return true; 
    }
    // Logique d'envoi cURL réelle irait ici.
    error_log("Tentative d'envoi WhatsApp vers $recipient pour la réservation " . $reservation_details['modele']);
    return true; 
}

/**
 * Génère la barre de navigation professionnelle.
 */
function generate_nav($current_page) {
    $nav_items = [
        'index' => 'Accueil',
        'contact' => 'Contact',
    ];
    
    echo '<nav>';
    echo '<ul>';
    foreach ($nav_items as $file => $label) {
        $class = ($file === $current_page) ? 'active' : '';
        echo "<li><a href='{$file}.php' class='{$class}'>{$label}</a></li>";
    }
    echo '</ul>';
    echo '</nav>';
}
?>
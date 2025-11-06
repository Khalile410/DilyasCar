<?php
// --- LANGUE PAR DÉFAUT ---
$lang_code = $_GET['lang'] ?? 'fr';
$lang_code = in_array($lang_code, ['fr','en','ar']) ? $lang_code : 'fr';
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'location_voitures');

try {
    $bdd = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Constantes entreprise
define('NOM_ENTREPRISE', 'Dilyas Car Location');
define('DEVISE', 'MAD');
define('TELEPHONE_WHATSAPP_PRINCIPAL', '212671258060');
define('TELEPHONE_WHATSAPP_SECONDAIRE', '212649636628');
define('CONTACT_EMAIL', 'Khalile410@gmail.com');

// Fonctions utiles
function sanitize_input(?string $data): string {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

function send_whatsapp_confirmation(string $telephone, string $prenom, array $details) {
    $message = "Bonjour {$prenom},\n";
    $message .= "✅ Votre réservation chez " . NOM_ENTREPRISE . " a été enregistrée (Statut: En Attente de Paiement).\n";
    $message .= "🚗 Modèle: {$details['modele']}\n";
    $message .= "🗓️ Période: Du {$details['date_debut']} au {$details['date_fin']}\n";
    $message .= "💰 Total: " . number_format($details['prix_total'], 2, ',', ' ') . " " . DEVISE . "\n";
    $message .= "Un agent vous contactera pour confirmer les détails et le paiement.";
    error_log("SIMULATION WHATSAPP ENVOYÉE à {$telephone}: " . $message);
}

function generate_nav(string $current_page = 'index', string $lang = 'fr') {
    $links = [
        'index' => ['fr'=>'Accueil','en'=>'Home','ar'=>'الرئيسية'],
        'contact' => ['fr'=>'Contact','en'=>'Contact','ar'=>'اتصل بنا'],
    ];
    echo '<nav><ul>';
    foreach ($links as $file => $labels) {
        $class = ($file === $current_page) ? 'active' : '';
        echo "<li><a href=\"{$file}.php?lang={$lang}\" class=\"{$class}\">{$labels[$lang]}</a></li>";
    }
    echo '</ul></nav>';
}

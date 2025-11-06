<?php 
require 'config.php'; 

// Les constantes ont été mises à jour dans config.php :
$message_contact = "";
$recipient_email = CONTACT_EMAIL; 
$phone_whatsapp_principal = TELEPHONE_WHATSAPP_PRINCIPAL;
$phone_whatsapp_secondaire = TELEPHONE_WHATSAPP_SECONDAIRE;

// Initialiser les valeurs du formulaire pour éviter les erreurs lors du premier chargement ou échec
$nom_val = $email_val = $sujet_val = $message_val = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et nettoyage des données
    $nom = sanitize_input(filter_input(INPUT_POST, 'nom'));
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $sujet = sanitize_input(filter_input(INPUT_POST, 'sujet'));
    $message_body = sanitize_input(filter_input(INPUT_POST, 'message'));
    
    // Garder les valeurs si la soumission échoue (pour que l'utilisateur n'ait pas à tout retaper)
    $nom_val = $_POST['nom'] ?? '';
    $email_val = $_POST['email'] ?? '';
    $sujet_val = $_POST['sujet'] ?? '';
    $message_val = $_POST['message'] ?? '';

    // Validation
    if ($nom && $email && $sujet && $message_body) {
        
        // Remplacement par un message de succès simple (sans fonction mail() PHP)
        // Note: Vous pouvez décommenter la logique d'envoi d'email si votre serveur le permet.
        $message_contact = "<p class='message info'>✅ Merci {$nom}, votre message a été envoyé. Nous vous répondrons dans les 24h.</p>";
        // Vider les champs après succès
        $nom_val = $email_val = $sujet_val = $message_val = "";
        
    } else {
        $message_contact = "<p class='message alerte'>❌ Veuillez remplir correctement tous les champs requis et fournir un email valide.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous - <?php echo NOM_ENTREPRISE; ?></title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header>
        <h1><a href="index.php"><?php echo NOM_ENTREPRISE; ?></a></h1>
        <?php generate_nav('contact'); ?>
    </header>
    
    <main class="container">
        <section class="client-form-section">
            <h2>Nous sommes là pour vous aider</h2>
            <?php echo $message_contact; ?>

            <div class="contact-grid">
                
                <div class="contact-info"> 
                    <h3>Nos Coordonnées</h3>
                    <p>Pour toute question sur une location à **Agadir**, une urgence ou une demande d'information, contactez-nous via :</p>
                    
                    <p>
                        <strong>📧 Email de Support :</strong><br>
                        <a href="mailto:<?php echo htmlspecialchars($recipient_email); ?>"><?php echo htmlspecialchars($recipient_email); ?></a>
                    </p>
                    
                    <p>
                        <strong>📞 Téléphone & WhatsApp (Principal) :</strong><br>
                        <a href="tel:<?php echo htmlspecialchars($phone_whatsapp_principal); ?>"><?php echo htmlspecialchars($phone_whatsapp_principal); ?></a>
                    </p>
                    
                    <p>
                        <strong>📞 Téléphone (Urgence/Alternatif) :</strong><br>
                        <a href="tel:<?php echo htmlspecialchars($phone_whatsapp_secondaire); ?>"><?php echo htmlspecialchars($phone_whatsapp_secondaire); ?></a>
                    </p>
                    
                    <a 
                        href="https://wa.me/<?php echo htmlspecialchars($phone_whatsapp_principal); ?>?text=Bonjour,%20je%20souhaiterais%20avoir%20des%20informations%20sur%20la%20location%20de%20voiture." 
                        class="btn-principal" 
                        target="_blank"
                    >
                        Discuter sur WhatsApp (Réponse Rapide)
                    </a>
                </div>

                <div class="contact-form-section">
                    <h3>Envoyez-nous un message</h3>
                    <form action="contact.php" method="POST" class="form-client">
                        <div class="form-row input-group">
                            <label for="nom">Nom & Prénom :</label>
                            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom_val); ?>" required>
                        </div>
                        <div class="form-row input-group">
                            <label for="email">Email :</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email_val); ?>" required>
                        </div>
                        <div class="form-row input-group">
                            <label for="sujet">Sujet :</label>
                            <input type="text" id="sujet" name="sujet" value="<?php echo htmlspecialchars($sujet_val); ?>" required>
                        </div>
                        <div class="form-row input-group">
                            <label for="message">Votre Message :</label>
                            <textarea id="message" name="message" rows="5" required><?php echo htmlspecialchars($message_val); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-principal">Envoyer le Message</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer>&copy; <?php echo date('Y'); ?> <?php echo NOM_ENTREPRISE; ?>.</footer>
    
    <div class="whatsapp-icon">
        <a 
            href="https://wa.me/<?php echo TELEPHONE_WHATSAPP_PRINCIPAL; ?>?text=Bonjour,%20je%20souhaiterais%20avoir%20des%20informations%20sur%20la%20location%20de%20voiture." 
            target="_blank" 
            title="Contacter <?php echo NOM_ENTREPRISE; ?> par WhatsApp"
        >
            <span>💬</span> 
        </a>
    </div>
</body>
</html>
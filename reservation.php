<?php
require 'config.php'; 

// Récupération des données depuis l'URL (GET)
$vehicule_id = filter_input(INPUT_GET, 'v_id', FILTER_VALIDATE_INT);
$date_debut = filter_input(INPUT_GET, 'dd', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$date_fin = filter_input(INPUT_GET, 'df', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$vehicule = null;
$prix_total = 0;
$duree_jours = 0;
$message_form = "";

// 1. Validation initiale des dates et ID
if (!$vehicule_id || !$date_debut || !$date_fin || strtotime($date_debut) === false || strtotime($date_fin) === false || $date_debut >= $date_fin) {
    // Redirection si les données de base sont manquantes ou invalides
    header('Location: index.php?message=dates_invalides');
    exit;
}

// 2. Calcul de la durée
try {
    $date1 = new DateTime($date_debut);
    $date2 = new DateTime($date_fin);
    // On ajoute un jour pour que la différence entre le 1er et le 2ème donne 1 jour de location
    $interval = $date1->diff($date2);
    $duree_jours = $interval->days;

    if ($duree_jours <= 0) {
        throw new Exception("Durée invalide.");
    }
    
} catch (Exception $e) {
    header('Location: index.php?message=dates_invalides_calcul');
    exit;
}

// 3. Récupération des informations sur le véhicule
try {
    $sql_vehicule = "SELECT * FROM vehicules WHERE id = :id AND statut = 'disponible'";
    $stmt_vehicule = $bdd->prepare($sql_vehicule);
    $stmt_vehicule->execute(['id' => $vehicule_id]);
    $vehicule = $stmt_vehicule->fetch(PDO::FETCH_ASSOC);

    if (!$vehicule) {
        // Redirection si le véhicule n'existe pas ou n'est plus disponible
        header('Location: index.php?message=vehicule_non_trouve');
        exit;
    }
    
    // Vérification de la disponibilité (double vérification)
    $sql_check = "SELECT COUNT(id) FROM reservations WHERE vehicule_id = :id AND statut IN ('confirmée', 'en_attente') AND (date_debut <= :date_fin AND date_fin >= :date_debut)";
    $stmt_check = $bdd->prepare($sql_check);
    $stmt_check->execute(['id' => $vehicule_id, 'date_debut' => $date_debut, 'date_fin' => $date_fin]);
    if ($stmt_check->fetchColumn() > 0) {
        header('Location: index.php?message=vehicule_indisponible_re');
        exit;
    }

    // Calcul du prix
    $prix_total = $vehicule['prix_jour'] * $duree_jours;

} catch (PDOException $e) {
    error_log("Erreur BDD réservation: " . $e->getMessage());
    header('Location: index.php?message=erreur_technique');
    exit;
}

// Initialisation des valeurs du formulaire client
$prenom_val = $nom_val = $email_val = $telephone_val = "";

// 4. Traitement du formulaire de réservation (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Récupération et nettoyage des données client
    $prenom = sanitize_input(filter_input(INPUT_POST, 'prenom'));
    $nom = sanitize_input(filter_input(INPUT_POST, 'nom'));
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    // Assainissement simple du téléphone (on garde les chiffres)
    $telephone = preg_replace('/[^0-9+]/', '', filter_input(INPUT_POST, 'telephone'));
    
    // Garder les valeurs en cas d'échec
    $prenom_val = $_POST['prenom'] ?? '';
    $nom_val = $_POST['nom'] ?? '';
    $email_val = $_POST['email'] ?? '';
    $telephone_val = $_POST['telephone'] ?? '';

    // Validation des données client
    if ($prenom && $nom && $email && $telephone) {
        
        try {
            // Insertion de la réservation dans la BDD
            $sql_insert = "INSERT INTO reservations (vehicule_id, client_nom, client_prenom, client_email, client_telephone, date_debut, date_fin, duree_jours, prix_total, date_reservation, statut) 
                           VALUES (:v_id, :nom, :prenom, :email, :telephone, :dd, :df, :duree, :total, NOW(), 'en_attente')";
            
            $stmt_insert = $bdd->prepare($sql_insert);
            $stmt_insert->execute([
                'v_id' => $vehicule_id,
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
                'dd' => $date_debut,
                'df' => $date_fin,
                'duree' => $duree_jours,
                'total' => $prix_total,
            ]);

            // Envoi de la confirmation WhatsApp (simulation)
            send_whatsapp_confirmation($telephone, $prenom, [
                'modele' => $vehicule['marque'] . ' ' . $vehicule['modele'],
                'date_debut' => $date_debut,
                'date_fin' => $date_fin,
                'prix_total' => $prix_total,
            ]);

            // Redirection vers l'accueil avec message de succès
            header('Location: index.php?reservation_success=true');
            exit;

        } catch (PDOException $e) {
            error_log("Erreur INSERT réservation: " . $e->getMessage());
            $message_form = "<p class='message alerte'>❌ Erreur lors de l'enregistrement de la réservation. Veuillez réessayer.</p>";
        }
        
    } else {
        $message_form = "<p class='message alerte'>❌ Veuillez remplir tous les champs correctement (Nom, Email valide, Téléphone).</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver <?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?> à Agadir | <?php echo NOM_ENTREPRISE; ?></title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header>
        <h1><a href="index.php"><?php echo NOM_ENTREPRISE; ?></a></h1>
        <?php generate_nav(); ?>
    </header>
    
    <main class="container">
        
        <section class="reservation-process">
            <h2>Finaliser votre réservation : <?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?></h2>
            
            <?php echo $message_form; ?>

            <div class="reservation-grid">
                
                <div class="recap-card">
                    <h3>Votre Récapitulatif</h3>
                    
                    <img 
                        src="<?php echo htmlspecialchars($vehicule['image_url'] ?? 'https://via.placeholder.com/200x150?text=Voiture'); ?>" 
                        alt="Image de <?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?>" 
                        class="recap-img"
                    >
                    
                    <p><strong>Modèle :</strong> <?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?></p>
                    
                    <hr>
                    
                    <p><strong>🗓️ Départ :</strong> <?php echo htmlspecialchars($date_debut); ?></p>
                    <p><strong>📅 Retour :</strong> <?php echo htmlspecialchars($date_fin); ?></p>
                    <p><strong>⏳ Durée :</strong> <?php echo $duree_jours; ?> jour(s)</p>
                    <p><strong>💵 Prix Journalier :</strong> <?php echo htmlspecialchars(number_format($vehicule['prix_jour'], 2, ',', ' ')); ?> <?php echo DEVISE; ?></p>
                    
                    <hr class="total-separator">
                    
                    <h4 class="total-price">
                        Total à Payer : 
                        <span><?php echo htmlspecialchars(number_format($prix_total, 2, ',', ' ')); ?> <?php echo DEVISE; ?></span>
                    </h4>
                    <p class="note-info">Un acompte pourra vous être demandé lors de la confirmation par téléphone.</p>
                </div>
                
                <div class="client-form-section">
                    <h3>Vos informations personnelles</h3>
                    <!--
                    <form action="reservation.php?v_id=<?php echo $vehicule_id; ?>&dd=<?php echo $date_debut; ?>&df=<?php echo $date_fin; ?>" method="POST" class="form-client">
                        
                        <div class="form-row input-group">
                            <label for="prenom">Prénom :</label>
                            <input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($prenom_val); ?>" required>
                        </div>
                        <div class="form-row input-group">
                            <label for="nom">Nom :</label>
                            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom_val); ?>" required>
                        </div>
                        <div class="form-row input-group">
                            <label for="email">Email :</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email_val); ?>" required>
                        </div>
                        <div class="form-row input-group">
                            <label for="telephone">Téléphone / WhatsApp (Pour confirmation) :</label>
                            <input type="tel" id="telephone" name="telephone" value="<?php echo htmlspecialchars($telephone_val); ?>" placeholder="+2126XXXXXXXX" required>
                        </div>
                        
                        <div class="cgv-checkbox input-group" style="margin-top: 20px;">
                            <input type="checkbox" id="cgv" name="cgv" required>
                            <label for="cgv">J'accepte les Conditions Générales de Location.</label>
                        </div>
                        
                        
                    </form>
-->

                    <div class="support-contact">
                        <p>Une question urgente ? Contactez-nous immédiatement :</p>
                        <a class="btn-principal" href="https://wa.me/<?php echo TELEPHONE_WHATSAPP_PRINCIPAL; ?>?text=Bonjour,%20je%20souhaiterais%20confirmer%20ma%20réservation%20pour%20le%20<?php echo $date_debut; ?>" 
                        target="_blank" >Confirmer la Réservation</a>
                    </div>
                </div>
                
            </div>
            
        </section>
        
    </main>

    <footer>&copy; <?php echo date('Y'); ?> <?php echo NOM_ENTREPRISE; ?>.</footer>
    
    <div class="whatsapp-icon">
        <a 
            href="https://wa.me/<?php echo TELEPHONE_WHATSAPP_PRINCIPAL; ?>?text=Bonjour,%20j'ai%20une%20question%20concernant%20une%20location%20à%20Agadir." 
            target="_blank" 
            title="Contacter <?php echo NOM_ENTREPRISE; ?> par WhatsApp"
        >
            <span>💬</span> 
        </a>
    </div>
</body>
</html>
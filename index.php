<?php 
require 'config.php'; 
// ... (Le code PHP de logique de recherche Reste le même)

// Dates par défaut : aujourd'hui + 3 jours
$date_aujourdhui = date('Y-m-d');
$date_debut = $date_aujourdhui;
$date_fin = date('Y-m-d', strtotime('+3 days'));
$tous_vehicules = [];
$message = "";
$search_executed = false;

// Message de succès après réservation
if (isset($_GET['reservation_success']) && $_GET['reservation_success'] === 'true') {
    $message = "<p class='message info'>✅ Votre réservation a été enregistrée avec succès. Un agent vous contactera sous peu pour finaliser le paiement.</p>";
}

// --- Traitement du formulaire ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_executed = true;

    $dd = filter_input(INPUT_POST, 'date_debut', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $df = filter_input(INPUT_POST, 'date_fin', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    if (empty($dd) || empty($df)) {
        $message = "<p class='message alerte'>⚠️ Veuillez sélectionner des dates valides.</p>";
    } elseif (!strtotime($dd) || !strtotime($df)) {
        $message = "<p class='message alerte'>⚠️ Les dates fournies ne sont pas valides.</p>";
    } elseif ($dd < $date_aujourdhui) {
        $message = "<p class='message alerte'>🚫 La date de départ ne peut pas être antérieure à aujourd'hui.</p>";
    } elseif ($dd >= $df) {
        $message = "<p class='message alerte'>🚫 La date de retour doit être postérieure à la date de départ.</p>";
    } else {
        $date_debut = $dd;
        $date_fin = $df;
    }
}

// --- Récupération des véhicules et vérification des réservations ---
try {
    $sql = "
        SELECT 
            v.*,
            COUNT(r.id) AS reservations_chevauchantes
        FROM vehicules v
        LEFT JOIN reservations r ON v.id = r.vehicule_id
            AND (r.statut IN ('confirmée', 'en_attente'))
            AND (r.date_debut <= :date_fin AND r.date_fin >= :date_debut)
        WHERE v.statut = 'disponible'
        GROUP BY v.id
        ORDER BY v.prix_jour ASC
    ";
    
    $stmt = $bdd->prepare($sql);
    $stmt->execute(['date_debut' => $date_debut, 'date_fin' => $date_fin]);
    $tous_vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($search_executed && empty($message)) {
        $disponibles_count = 0;
        foreach ($tous_vehicules as $vehicule) {
            if ($vehicule['reservations_chevauchantes'] == 0) {
                $disponibles_count++;
            }
        }

        if ($disponibles_count == 0) {
            $message = "<p class='message info'>😞 Aucun véhicule n’est disponible entre le <strong>" . htmlspecialchars($date_debut) . "</strong> et le <strong>" . htmlspecialchars($date_fin) . "</strong>.</p>";
        } else {
            $message = "<p class='message info'>🚗 <strong>$disponibles_count véhicule(s)</strong> disponible(s) du <strong>" . htmlspecialchars($date_debut) . "</strong> au <strong>" . htmlspecialchars($date_fin) . "</strong>.</p>";
        }
    }
} catch (PDOException $e) {
    error_log('Erreur SQL: ' . $e->getMessage());
    $message = "<p class='message alerte'>❌ Une erreur technique est survenue. Veuillez réessayer plus tard.</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Location de Voitures Pas Cher à Agadir | <?php echo NOM_ENTREPRISE; ?></title>
    <meta name="description" content="<?php echo NOM_ENTREPRISE; ?>, votre meilleure agence de location de voiture à Agadir. Réservez un véhicule neuf au meilleur prix, sans frais cachés. Service aéroport gratuit.">
    
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header>
        <h1><a href="index.php"><?php echo NOM_ENTREPRISE; ?></a></h1> 
        <?php generate_nav('index'); ?>
    </header>
    
    <main class="container">
        
        <section class="hero-section">
            <h1>Location de Voitures Pas Cher à Agadir | Réservez en Ligne avec <?php echo NOM_ENTREPRISE; ?></h1>
            <p>Louez la voiture idéale pour votre aventure au meilleur prix, garantie. Service **Aéroport Agadir Al Massira** inclus.</p>
        </section>

        <section class="landing-recherche">
            <h2>Vérifiez la disponibilité</h2>
            
            <form action="index.php" method="POST" class="form-recherche">
                <div class="input-group">
                    <label for="date_debut">Départ :</label>
                    <input type="date" id="date_debut" name="date_debut" value="<?php echo htmlspecialchars($date_debut); ?>" required>
                </div>
                <div class="input-group">
                    <label for="date_fin">Retour :</label>
                    <input type="date" id="date_fin" name="date_fin" value="<?php echo htmlspecialchars($date_fin); ?>" required>
                </div>
                <button type="submit" class="btn-principal">Rechercher</button>
            </form>
            <?php echo $message; ?>
        </section>
        
        <section class="resultats">
            <h3>Notre Flotte de Véhicules Disponibles à Agadir</h3>
            
            <div class="resultats-list">
                <?php foreach ($tous_vehicules as $vehicule): 
                    $est_disponible = ($vehicule['reservations_chevauchantes'] == 0);
                    $statut_class = $est_disponible ? 'available' : 'unavailable';
                    
                    $image_src = htmlspecialchars($vehicule['image_url'] ?? 'https://via.placeholder.com/300x200?text=Viras+Car'); 
                ?>
                    <div class="vehicule-card <?php echo $statut_class; ?>">
    <img 
        src="<?php echo $image_src; ?>" 
        alt="Location de <?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?> à Agadir" 
        class="vehicule-img"
    >
    <div class="vehicule-info">
        <h4><?php echo htmlspecialchars($vehicule['marque'] . ' ' . $vehicule['modele']); ?></h4>
        <p class="prix"><?php echo htmlspecialchars(number_format($vehicule['prix_jour'], 2, ',', ' ')); ?> <?php echo DEVISE; ?> / jour</p>
        <p class="description"><?php echo htmlspecialchars($vehicule['description'] ?? "Véhicule confortable et bien entretenu."); ?></p>
    </div>
<br>
    <div class="vehicule-action">
        <?php if ($est_disponible): ?>
            <a href="reservation.php?v_id=<?php echo $vehicule['id']; ?>&dd=<?php echo $date_debut; ?>&df=<?php echo $date_fin; ?>" class="btn-secondaire">
                Réserver Maintenant
            </a>
        <?php else: ?>
            <a href="index.php" class="btn-principal unavailable-btn">
                Choisir d'autres dates
            </a>
        <?php endif; ?>
    </div>
</div>

                <?php endforeach; ?>
            </div>
        </section>
        
        <section class="avantages-section">
            <h2>Pourquoi choisir Dilyas Car Location ?</h2>
            
            <div class="avantages-list">
                <div class="avantage-card">
                    <span>&#9989;</span>
                    <strong>Annulation Flexible</strong>
                    <p>Modifiez ou annulez sans frais jusqu'à 24h avant le départ.</p>
                </div>
                <div class="avantage-card">
                    <span>✨</span>
                    <strong>Véhicules Neufs</strong>
                    <p>Flotte renouvelée régulièrement pour plus de confort et sécurité.</p>
                </div>
                <div class="avantage-card">
                    <span>&#36;</span>
                    <strong>Meilleur Prix Garanti</strong>
                    <p>Nous vous offrons les meilleurs tarifs du marché.</p>
                </div>
            </div>
            
        </section>
        
        <section class="cta-final">
            <h2>Besoin d'aide ou d'un conseil ?</h2>
            <p>Contactez notre équipe de support 24/7. Nous sommes là pour vous aider.</p>
            <a href="contact.php" class="btn-principal" style="margin-top: 20px;">
                Nous Contacter
            </a>
    <!-- ==========================================================
   SECTION SEO-TEXT COMPLETE AVEC ICONES
   ========================================================== -->
<section class="seo-text animate-on-scroll">
    <h2>Dilyas Car Location : La <strong>Meilleure Solution de Location de Voiture à Agadir</strong></h2>
    <p>
        Vous recherchez une <strong>location de voiture fiable et économique à Agadir</strong> ? <strong><?php echo NOM_ENTREPRISE; ?></strong> est votre partenaire de confiance. Notre agence propose des véhicules récents et bien entretenus pour tous vos déplacements au Maroc. Nous assurons la <strong>livraison et récupération à l'Aéroport Agadir Al Massira (AGA)</strong> et dans les hôtels principaux.
    </p>
    <p>
        De la petite citadine économique (type Dacia Logan ou Hyundai i10) au SUV spacieux (Duster), notre flotte est régulièrement entretenue pour garantir votre sécurité et votre confort. Réservez en ligne en quelques clics pour bénéficier de nos tarifs transparents.
    </p>
    <h3>Pourquoi choisir Dilyas Car Location pour votre location à Agadir ?</h3>
    <ul class="seo-list">
        <li><span class="icon">💰</span> Prix tout compris pour votre <strong>location de voiture à Agadir</strong>, sans surprise.</li>
        <li><span class="icon">🛡️</span> Assurance complète incluse pour tous nos véhicules.</li>
        <li><span class="icon">📱</span> Support client 24/7 disponible sur WhatsApp pour vos réservations.</li>
    </ul>
</section>

<!-- ==========================================================
   CSS pour SEO-TEXT avec icônes et animation
   ========================================================== -->
<style>
.seo-text {
    background-color: #e0e0e0;
    padding: 40px 30px;
    border-radius: 25px;
    box-shadow: -5px -5px 15px rgba(255,255,255,0.7), 5px 5px 15px rgba(0,0,0,0.1);
    margin: 40px 0;
    line-height: 1.7;
    text-align: left;
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s ease-out;
}

.seo-text.in-view {
    opacity: 1;
    transform: translateY(0);
}

.seo-text h2 {
    color: #007bff;
    font-size: 2em;
    font-weight: 800;
    margin-bottom: 20px;
}

.seo-text h3 {
    color: #007bff;
    font-size: 1.5em;
    font-weight: 700;
    margin: 25px 0 15px 0;
}

.seo-text p {
    color: #343a40;
    font-size: 1.05em;
    margin-bottom: 15px;
}

.seo-list {
    list-style: none;
    padding-left: 0;
}

.seo-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    font-size: 1em;
    color: #343a40;
}

.seo-list .icon {
    font-size: 1.5em;
    color: #28a745; /* Couleur verte pour les icônes */
}

.seo-text strong {
    color: #007bff;
}

/* Responsive pour mobile */
@media (max-width: 768px) {
    .seo-text {
        padding: 30px 20px;
    }
    .seo-text h2 {
        font-size: 1.6em;
    }
    .seo-text h3 {
        font-size: 1.3em;
    }
    .seo-text p, .seo-list li {
        font-size: 0.95em;
    }
    .seo-list .icon {
        font-size: 1.3em;
    }
}
</style>

<!-- ==========================================================
   JavaScript pour animation au scroll
   ========================================================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const elements = document.querySelectorAll('.animate-on-scroll');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
            }
        });
    }, { threshold: 0.2 });

    elements.forEach(el => observer.observe(el));
});
</script>

        
    </main>

    <footer>&copy; <?php echo date('Y'); ?> <?php echo NOM_ENTREPRISE; ?>. Tous droits réservés.</footer>

    <div class="whatsapp-icon">
        <a 
            href="https://wa.me/<?php echo TELEPHONE_WHATSAPP; ?>?text=Bonjour,%20je%20souhaiterais%20avoir%20des%20informations%20sur%20la%20location%20de%20voiture." 
            target="_blank" 
            title="Contacter <?php echo NOM_ENTREPRISE; ?> par WhatsApp"
        >
            <span>💬</span> 
        </a>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const dateDebut = document.getElementById("date_debut");
        const dateFin = document.getElementById("date_fin");

        const today = new Date().toISOString().split("T")[0];
        dateDebut.setAttribute("min", today);
        dateFin.setAttribute("min", today);

        dateDebut.addEventListener("change", () => {
            dateFin.min = dateDebut.value;
            if (dateFin.value && dateFin.value <= dateDebut.value) {
                dateFin.value = "";
            }
        });
    });
    </script>
</body>
</html>
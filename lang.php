<?php
// Langues disponibles
$lang_code = $_GET['lang'] ?? 'fr';

// Textes FR/EN/AR
$lang = [
    'fr' => [
        'reservation' => 'Réservation',
        'prix_total' => 'Prix total',
        'jours' => 'jours',
        'prenom' => 'Prénom',
        'nom' => 'Nom',
        'email' => 'Email',
        'telephone' => 'Téléphone',
        'accepter_cgv' => 'J\'accepte les Conditions Générales de Vente (CGV)',
        'confirmer_reservation' => 'Confirmer la réservation',
        'remplir_champs' => 'Veuillez remplir tous les champs requis.',
        'erreur_serveur' => 'Erreur serveur, veuillez réessayer plus tard.',
    ],
    'en' => [
        'reservation' => 'Reservation',
        'prix_total' => 'Total Price',
        'jours' => 'days',
        'prenom' => 'First Name',
        'nom' => 'Last Name',
        'email' => 'Email',
        'telephone' => 'Phone',
        'accepter_cgv' => 'I accept the Terms and Conditions (T&C)',
        'confirmer_reservation' => 'Confirm Reservation',
        'remplir_champs' => 'Please fill in all required fields.',
        'erreur_serveur' => 'Server error, please try again later.',
    ],
    'ar' => [
        'reservation' => 'الحجز',
        'prix_total' => 'السعر الإجمالي',
        'jours' => 'أيام',
        'prenom' => 'الاسم الأول',
        'nom' => 'اللقب',
        'email' => 'البريد الإلكتروني',
        'telephone' => 'رقم الهاتف',
        'accepter_cgv' => 'أوافق على الشروط والأحكام',
        'confirmer_reservation' => 'تأكيد الحجز',
        'remplir_champs' => 'يرجى ملء جميع الحقول المطلوبة.',
        'erreur_serveur' => 'خطأ في الخادم، يرجى المحاولة مرة أخرى لاحقًا.',
    ],
];
?>

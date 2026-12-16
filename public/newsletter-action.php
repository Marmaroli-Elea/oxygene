<?php
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/');
csrf_check();

$retour = $_POST['retour'] ?? '/';
if (!str_starts_with($retour, '/') || str_starts_with($retour, '//')) $retour = '/';

$email = trim($_POST['email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash('Adresse e-mail invalide, réessayez.');
    redirect($retour);
}

// Si l'adresse existe déjà, on la réactive simplement (pas de doublon)
db()->prepare('INSERT INTO newsletter (email) VALUES (?) ON DUPLICATE KEY UPDATE actif = 1')
    ->execute([$email]);

flash('Merci ! Votre première bouffée d\'air frais arrive bientôt.');
redirect($retour);
<?php
require __DIR__ . '/includes/init.php';

$ref = $_SESSION['derniere_commande'] ?? '';
$s = db()->prepare('SELECT * FROM commandes WHERE reference = ?');
$s->execute([$ref]);
$commande = $s->fetch();
if (!$commande) redirect('/');

$titre = 'Commande confirmée — Oxygène';
require __DIR__ . '/includes/header.php';
$heroTitre = 'Merci !';
$heroSeed = 7;
require __DIR__ . '/includes/hero.php';
$etapeIndex = 4;
require __DIR__ . '/includes/etapes.php';
?>

<section class="wrap section">
  <div class="confirmation">
    <span class="confirmation__check" aria-hidden="true">✓</span>
    <h2>Sommet atteint, commande confirmée !</h2>
    <p>Merci <?= e($commande['prenom_livraison']) ?>. Votre commande <strong><?= e($commande['reference']) ?></strong> d'un montant de <strong><?= prix($commande['total_ttc']) ?></strong> est validée.<br>
       Un e-mail de confirmation va être envoyé à <?= e($commande['email']) ?>.</p>
    <div class="boutons">
      <a href="/compte.php" class="btn">Suivre ma commande</a>
      <a href="/" class="btn btn--outline">Retour à l'accueil</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
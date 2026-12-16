<?php
require __DIR__ . '/includes/init.php';
$produits = get_produits([], 3);

$titre = 'Oxygène — Respirer la liberté';
require __DIR__ . '/includes/header.php';

$heroTitre = 'Respirer';
$heroAccent = 'la liberté';
$heroTexte = 'Depuis 10 ans, Oxygène accompagne celles et ceux qui choisissent l\'aventure, la nature et la liberté.';
$heroBoutons = true;
require __DIR__ . '/includes/hero.php';
?>

<section class="wrap section">
  <div class="section__head">
    <h2>Les incontournables de la saison</h2>
    <a href="/categorie.php?slug=vetements" class="btn btn--outline">Voir tous les produits</a>
  </div>
  <div class="grille-produits">
    <?php foreach ($produits as $p) { require __DIR__ . '/includes/product-card.php'; } ?>
  </div>
</section>

<!-- À toi : bandeau, "10 ans d'expertise", Club, CTA final -->

<?php require __DIR__ . '/includes/footer.php'; ?>
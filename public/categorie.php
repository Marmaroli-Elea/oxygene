<?php
require __DIR__ . '/includes/init.php';

$slug = $_GET['slug'] ?? '';
$categorie = get_categorie($slug);
if (!$categorie) {
    http_response_code(404);
    $titre = 'Page introuvable — Oxygène';
    require __DIR__ . '/includes/header.php';
    echo '<section class="wrap section"><h2>Catégorie introuvable</h2><p><a class="btn" href="/">Retour à l\'accueil</a></p></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$sous = $_GET['sous'] ?? '';
$sousCategories = get_sous_categories((int) $categorie['id']);
$produits = get_produits(['categorie' => $slug, 'sous' => $sous]);
$nb = count($produits);

$titre = $categorie['nom'] . ' — Oxygène';
$page = $slug;
require __DIR__ . '/includes/header.php';

$heroTitre = $categorie['nom'];
$heroSeed = (int) $categorie['id'] * 7;
require __DIR__ . '/includes/hero.php';
?>

<section class="wrap section">
  <nav class="filtres" aria-label="Filtrer par sous-catégorie">
    <ul>
      <li><a href="?slug=<?= e($slug) ?>" <?= $sous === '' ? 'aria-current="page"' : '' ?>>Tout</a></li>
      <?php foreach ($sousCategories as $sc): ?>
        <li><a href="?slug=<?= e($slug) ?>&amp;sous=<?= e($sc['slug']) ?>" <?= $sous === $sc['slug'] ? 'aria-current="page"' : '' ?>><?= e($sc['nom']) ?></a></li>
      <?php endforeach; ?>
    </ul>
    <span class="filtres__nb"><?= $nb ?> résultat<?= $nb > 1 ? 's' : '' ?></span>
  </nav>

  <?php if ($produits): ?>
    <div class="grille-produits">
      <?php foreach ($produits as $p) { require __DIR__ . '/includes/product-card.php'; } ?>
    </div>
  <?php else: ?>
    <p>Aucun produit dans cette catégorie pour le moment.</p>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
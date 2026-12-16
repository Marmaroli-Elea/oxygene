<?php
// Chaque page peut définir $titre et $page avant d'inclure ce fichier
$titre = $titre ?? 'Oxygène — Vêtements et équipements outdoor';
$page = $page ?? '';
$nbPanier = array_sum($_SESSION['panier'] ?? []);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="nav">
  <div class="wrap nav__inner">
    <a href="/" class="nav__logo"><img src="/assets/img/logo2.svg" alt="Oxygène"></a>

    <nav aria-label="Navigation principale">
      <ul class="nav__links">
        <li><a href="/categorie.php?slug=vetements" <?= $page === 'vetements' ? 'aria-current="page"' : '' ?>>Vêtements</a></li>
        <li><a href="/categorie.php?slug=chaussures" <?= $page === 'chaussures' ? 'aria-current="page"' : '' ?>>Chaussures</a></li>
        <li><a href="/categorie.php?slug=accessoires" <?= $page === 'accessoires' ? 'aria-current="page"' : '' ?>>Accessoires</a></li>
        <li><a href="/a-propos.php" <?= $page === 'a-propos' ? 'aria-current="page"' : '' ?>>À propos</a></li>
        <li><a href="/contact.php" <?= $page === 'contact' ? 'aria-current="page"' : '' ?>>Contact</a></li>
      </ul>
    </nav>

    <div class="nav__actions">
      <a href="#newsletter" class="nav__newsletter">Newsletter</a>
      <a href="/compte.php" class="nav__icon" aria-label="Mon compte">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6" stroke-linecap="round"/></svg>
    </a>
    <a href="/panier.php" class="nav__cart" aria-label="Panier, <?= $nbPanier ?> article(s)">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 8h14l-1.2 12H6.2L5 8z" stroke-linejoin="round"/><path d="M9 8V6a3 3 0 016 0v2"/></svg>
    <span class="nav__badge"><?= $nbPanier ?></span>
    </a>
    </div>
  </div>
</header>
<?php if ($msg = flash()): ?>
  <div class="toast" role="status">
    <?= e($msg) ?>
    <?php if (str_contains($msg, 'panier')): ?><a href="/panier.php">Voir mon panier →</a><?php endif; ?>
  </div>
<?php endif; ?>
<main>
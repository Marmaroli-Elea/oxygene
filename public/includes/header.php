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
    <a href="/" class="nav__logo">oxygène</a>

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
      <a href="/compte.php" aria-label="Mon compte">Compte</a>
      <a href="/panier.php" class="nav__cart" aria-label="Panier, <?= $nbPanier ?> article(s)">
        Panier <span class="nav__badge"><?= $nbPanier ?></span>
      </a>
    </div>
  </div>
</header>
<main>
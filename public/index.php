<?php
// 1. On charge la connexion à la base et nos fonctions
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

// 2. On écrit la requête SQL (celle testée dans phpMyAdmin)
$sql = "
    SELECT p.nom, p.slug, p.est_nouveau, sc.nom AS sous_categorie,
           MIN(ROUND(v.prix_ht * (1 + v.taux_tva / 100), 2)) AS prix_ttc
    FROM produits p
    JOIN sous_categories sc ON sc.id = p.id_sous_categorie
    JOIN variantes v ON v.id_produit = p.id
    WHERE p.statut = 'en_ligne'
    GROUP BY p.id
    ORDER BY p.date_creation DESC
";

// 3. On l'exécute et on récupère tous les produits dans un tableau
$produits = db()->query($sql)->fetchAll();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Oxygène</title>
</head>
<body>
  <h1>Nos produits</h1>

  <ul>
    <?php foreach ($produits as $p): ?>
      <li>
        <small><?= e($p['sous_categorie']) ?></small><br>
        <strong><?= e($p['nom']) ?></strong>
        <?php if ($p['est_nouveau']): ?>
          — Nouveau
        <?php endif; ?>
        <br>
        à partir de <?= prix($p['prix_ttc']) ?>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
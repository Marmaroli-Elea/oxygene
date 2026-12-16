<?php
require __DIR__ . '/includes/init.php';

$sql = "
    SELECT p.nom, p.slug, p.est_nouveau, sc.nom AS sous_categorie,
           MIN(ROUND(v.prix_ht * (1 + v.taux_tva / 100), 2)) AS prix_ttc
    FROM produits p
    JOIN sous_categories sc ON sc.id = p.id_sous_categorie
    JOIN variantes v ON v.id_produit = p.id
    WHERE p.statut = 'en_ligne'
    GROUP BY p.id
    ORDER BY p.est_nouveau DESC, p.date_creation DESC
    LIMIT 4
";
$produits = db()->query($sql)->fetchAll();

$titre = 'Oxygène — Explorez autrement';
require __DIR__ . '/includes/header.php';
?>

<h1>Nos produits</h1>
<ul>
  <?php foreach ($produits as $p): ?>
    <li>
      <small><?= e($p['sous_categorie']) ?></small><br>
      <strong><?= e($p['nom']) ?></strong>
      <?php if ($p['est_nouveau']): ?> — Nouveau<?php endif; ?>
      <br>
      à partir de <?= prix($p['prix_ttc']) ?>
    </li>
  <?php endforeach; ?>
</ul>

<?php require __DIR__ . '/includes/footer.php'; ?>
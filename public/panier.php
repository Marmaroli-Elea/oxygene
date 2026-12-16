<?php
require __DIR__ . '/includes/init.php';

$lignes = panier_lignes();
$total = panier_total($lignes);
$nb = array_sum(array_column($lignes, 'quantite'));
$suggestions = get_produits(['exclure' => $lignes[0]['id_produit'] ?? 0], 3);

$titre = 'Mon panier — Oxygène';
require __DIR__ . '/includes/header.php';
$heroTitre = 'Mon panier';
$heroSeed = 7;
require __DIR__ . '/includes/hero.php';
?>
<?php $etapeIndex = 0; require __DIR__ . '/includes/etapes.php'; ?>

<section class="wrap section panier">
  <div class="panier__lignes">
    <?php if (!$lignes): ?>
      <div class="panier__vide">
        <h2>Votre panier est vide</h2>
        <p>L'aventure n'attend que vous.</p>
        <a href="/categorie.php?slug=vetements" class="btn">Découvrir les produits</a>
      </div>
    <?php endif; ?>

    <?php foreach ($lignes as $l): ?>
      <article class="ligne-panier">
        <div class="ligne-panier__image"></div>
        <div class="ligne-panier__infos">
          <span class="eyebrow"><?= e($l['sous_categorie']) ?></span>
          <h3><a href="/produit.php?slug=<?= e($l['slug']) ?>"><?= e($l['nom']) ?></a></h3>
          <p><?= e($l['couleur']) ?><?= $l['taille'] !== 'Unique' ? ' · Taille ' . e($l['taille']) : '' ?></p>
          <form action="/panier-action.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="id_variante" value="<?= (int) $l['id'] ?>">
            <button type="submit" class="lien">Retirer</button>
          </form>
        </div>
        <div class="quantite">
          <form action="/panier-action.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="modifier">
            <input type="hidden" name="id_variante" value="<?= (int) $l['id'] ?>">
            <input type="hidden" name="quantite" value="<?= $l['quantite'] - 1 ?>">
            <button type="submit" aria-label="Diminuer la quantité">−</button>
          </form>
          <span><?= (int) $l['quantite'] ?></span>
          <form action="/panier-action.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="modifier">
            <input type="hidden" name="id_variante" value="<?= (int) $l['id'] ?>">
            <input type="hidden" name="quantite" value="<?= $l['quantite'] + 1 ?>">
            <button type="submit" aria-label="Augmenter la quantité">+</button>
          </form>
        </div>
        <span class="ligne-panier__prix"><?= prix($l['total']) ?></span>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if ($lignes): ?>
    <aside class="recap">
      <h2>Récapitulatif</h2>
      <p class="recap__ligne"><span>Sous-total (<?= $nb ?> article<?= $nb > 1 ? 's' : '' ?>)</span><span><?= prix($total) ?></span></p>
      <p class="recap__ligne"><span>Livraison</span><span>À l'étape suivante</span></p>
      <p class="recap__total"><span>Total</span><span><?= prix($total) ?></span></p>
      <a href="/commande.php" class="btn">Passer commande</a>
      <p class="recap__info">Paiement sécurisé · Retour sous 30 jours</p>
    </aside>
  <?php endif; ?>
</section>

<?php if ($suggestions): ?>
<section class="wrap section">
  <h2 class="section__titre">Complétez votre équipement</h2>
  <div class="grille-produits">
    <?php foreach ($suggestions as $p) { require __DIR__ . '/includes/product-card.php'; } ?>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
<article class="card-produit">
  <a href="/produit.php?slug=<?= e($p['slug']) ?>" class="card-produit__image">
        <?php $img = image_principale((int) $p['id']); ?>
    <?php if ($img): ?>
      <img src="<?= e($img['emplacement']) ?>" alt="<?= e($img['texte_alt']) ?>" loading="lazy">
    <?php endif; ?>
    <?php if ($p['est_nouveau']): ?><span class="badge">Nouveau</span><?php endif; ?>
  </a>
  <div class="card-produit__body">
    <span class="eyebrow"><?= e($p['sous_categorie']) ?></span>
    <h3><a href="/produit.php?slug=<?= e($p['slug']) ?>"><?= e($p['nom']) ?></a></h3>
    <p><?= e(mb_strimwidth($p['description'], 0, 70, '…')) ?></p>
    <div class="card-produit__bottom">
      <span class="card-produit__prix"><?= prix($p['prix_ttc']) ?></span>
      <form action="/panier-action.php" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="ajouter">
        <input type="hidden" name="id_variante" value="<?= (int) $p['id_variante'] ?>">
        <input type="hidden" name="retour" value="<?= e($_SERVER['REQUEST_URI']) ?>">
        <button type="submit" class="btn btn--small">Ajouter</button>
      </form>
    </div>
  </div>
</article>
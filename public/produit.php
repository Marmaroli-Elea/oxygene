<?php
require __DIR__ . '/includes/init.php';

$produit = get_produit($_GET['slug'] ?? '');
if (!$produit) {
    http_response_code(404);
    $titre = 'Produit introuvable — Oxygène';
    require __DIR__ . '/includes/header.php';
    echo '<section class="wrap section"><h2>Produit introuvable</h2><p><a class="btn" href="/">Retour à l\'accueil</a></p></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$variantes  = get_variantes((int) $produit['id']);
$couleurs   = array_values(array_unique(array_column($variantes, 'couleur')));
$tailles    = array_values(array_unique(array_column($variantes, 'taille')));
// Photos rangées par couleur : ['Noir' => [[src, alt, vue], ...], 'Kaki' => [...]]
$nomsVues = [1 => 'Face', 2 => 'Dos', 3 => 'Détail', 4 => 'Porté'];
$galerie = [];
foreach (get_images((int) $produit['id']) as $img) {
    $galerie[$img['couleur']][] = [
        'src' => $img['emplacement'],
        'alt' => $img['texte_alt'],
        'vue' => $nomsVues[$img['ordre']] ?? 'Vue',
    ];
}
$imagesDepart = $galerie[$couleurs[0]] ?? [];
$prixMin    = min(array_column($variantes, 'prix_ttc'));
$similaires = get_produits(['categorie' => $produit['categorie_slug'], 'exclure' => $produit['id']], 3);

$titre = $produit['nom'] . ' — Oxygène';
$page = $produit['categorie_slug'];
require __DIR__ . '/includes/header.php';
?>

<section class="hero hero--produit">
  <canvas class="hero__terrain" data-terrain data-seed="41" data-pitch="-6" aria-hidden="true"></canvas>
  <div class="wrap produit">
        <div class="produit__galerie" data-galerie="<?= e(json_encode($galerie, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>">
      <div class="produit__image" id="produit-image">
        <img id="produit-photo" src="<?= e($imagesDepart[0]['src'] ?? '') ?>" alt="<?= e($imagesDepart[0]['alt'] ?? '') ?>" <?= $imagesDepart ? '' : 'hidden' ?>>
        <span id="produit-vue" <?= $imagesDepart ? 'hidden' : '' ?>>Photo à venir</span>
      </div>
      <div class="produit__vues" id="produit-vues">
        <?php foreach ($imagesDepart as $i => $img): ?>
          <button type="button" class="pastille <?= $i === 0 ? 'is-active' : '' ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"
                  data-src="<?= e($img['src']) ?>" data-alt="<?= e($img['alt']) ?>"><?= e($img['vue']) ?></button>
        <?php endforeach; ?>
      </div>
    </div>
    

    <div class="produit__infos">
      <nav class="fil-ariane" aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> / <a href="/categorie.php?slug=<?= e($produit['categorie_slug']) ?>"><?= e($produit['categorie']) ?></a> / <span aria-current="page"><?= e($produit['nom']) ?></span>
      </nav>
      <span class="eyebrow"><?= e($produit['sous_categorie']) ?></span>
      <h1 class="produit__nom"><?= e($produit['nom']) ?></h1>
      <p class="produit__prix"><?= prix($prixMin) ?></p>
      <p><?= e($produit['description']) ?></p>

      <form action="/panier-action.php" method="post" class="produit__form">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="ajouter">
        <input type="hidden" name="id_produit" value="<?= (int) $produit['id'] ?>">
        <input type="hidden" name="retour" value="<?= e($_SERVER['REQUEST_URI']) ?>">
        <div class="choix-ligne">
        <fieldset class="choix">
          <legend>Couleur</legend>
          <?php foreach ($couleurs as $i => $c): ?>
            <label class="choix-couleur" title="<?= e($c) ?>">
              <input type="radio" name="couleur" value="<?= e($c) ?>" <?= $i === 0 ? 'checked' : '' ?> required>
              <span style="background: <?= couleur_hex($c) ?>"></span>
              <span class="sr-only"><?= e($c) ?></span>
            </label>
          <?php endforeach; ?>
        </fieldset>
        </div>
        <div class="choix-ligne">
        <fieldset class="choix">
          <legend>Taille</legend>
          <?php foreach ($tailles as $t): ?>
            <label class="choix-taille">
              <input type="radio" name="taille" value="<?= e($t) ?>" <?= count($tailles) === 1 ? 'checked' : '' ?> required>
              <span><?= e($t) ?></span>
            </label>
          <?php endforeach; ?>
        </fieldset>
        </div>
        <div class="produit__achat">
          <div class="quantite">
            <button type="button" id="qte-moins" aria-label="Diminuer la quantité">−</button>
            <input type="number" id="qte" name="quantite" value="1" min="1" max="9" class="quantite__valeur" aria-label="Quantité" readonly>
            <button type="button" id="qte-plus" aria-label="Augmenter la quantité">+</button>
          </div>
          <button type="submit" class="btn">Ajouter au panier</button>
        </div>
      </form>

      <ul class="reassurance">
        <li>Livraison offerte dès 200 €</li>
        <li>Retour sous 30 jours</li>
        <li>Réparation Oxygène</li>
        <li>+ 20 points Club Oxygène</li>
      </ul>
    </div>
  </div>
</section>

<section class="wrap section">
  <h2>Pensé sur le terrain</h2>
  <div class="atouts">
    <div class="atout"><h3>Testé sur le terrain</h3><p>Chaque modèle est éprouvé par l'équipe et la communauté avant d'entrer en collection.</p></div>
    <div class="atout"><h3>Réparable</h3><p>Pièces et conseils de réparation pour prolonger sa vie, saison après saison.</p></div>
    <div class="atout"><h3>Durable</h3><p>Des matériaux résistants pour tout type d'activité.</p></div>
  </div>
</section>

<section class="section details-produit">
  <div class="wrap">
    <details open><summary>Description</summary><p><?= nl2br(e($produit['description'])) ?></p></details>
    <details><summary>Caractéristiques techniques</summary><p><?= nl2br(e($produit['caracteristiques_techniques'])) ?></p></details>
    <details><summary>Guide des tailles et entretien</summary><p><?= nl2br(e($produit['guide_tailles'] ?? 'Taille unique.')) ?></p></details>
    <details><summary>Livraison et retour</summary><p>Livraison sous 3 à 5 jours ouvrés, offerte dès 200 €. Retours gratuits sous 30 jours.</p></details>
  </div>
</section>

<?php if ($similaires): ?>
<section class="wrap section">
  <h2 class="section__titre">Complétez votre équipement</h2>
  <div class="grille-produits">
    <?php foreach ($similaires as $p) { require __DIR__ . '/includes/product-card.php'; } ?>
  </div>
</section>
<?php endif; ?>
<script src="/assets/js/produit.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
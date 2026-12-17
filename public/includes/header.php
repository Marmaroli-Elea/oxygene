<?php
// Chaque page peut définir $titre et $page avant d'inclure ce fichier
$titre = $titre ?? 'Oxygène — Vêtements et équipements outdoor';
$page = $page ?? '';
$nbPanier = array_sum($_SESSION['panier'] ?? []);

// Contenu du méga-menu
$menu = [
    'vetements' => [
        'nom' => 'Vêtements', 'href' => '/categorie.php?slug=vetements', 'kicker' => 'Collection',
        'texte' => 'Des couches techniques pensées pour durer, du sentier à la ville.',
        'produit' => 'veste-impermeable-crete', 'une' => '', 'teinte' => '#C9DBF2',
        'icone' => 'M8 3l-5 3v6h3v9h12v-9h3V6l-5-3-2 3h-4z', 'liens' => [],
    ],
    'chaussures' => [
        'nom' => 'Chaussures', 'href' => '/categorie.php?slug=chaussures', 'kicker' => 'Collection',
        'texte' => 'Accroche, maintien et confort pour chaque terrain.',
        'produit' => 'chaussures-vallon-mid', 'une' => '', 'teinte' => '#E6CFB2',
        'icone' => 'M7 3h6v9l6 3c1.5 1 2 2 2 4v2H5V3z', 'liens' => [],
    ],
    'accessoires' => [
        'nom' => 'Accessoires', 'href' => '/categorie.php?slug=accessoires', 'kicker' => 'Collection',
        'texte' => 'Les petits indispensables qui font les grandes sorties.',
        'produit' => 'sac-a-dos-escapade-28-l', 'une' => '', 'teinte' => '#D7DFC0',
        'icone' => 'M7 7a5 5 0 0110 0v14H7z M9 14h6v4H9z', 'liens' => [],
    ],
    'a-propos' => [
        'nom' => 'À propos', 'href' => '/a-propos.php', 'kicker' => 'Oxygène',
        'texte' => 'Dix ans d\'aventures, une équipe et des valeurs.',
        'une' => '10 ans d\'expertise outdoor', 'teinte' => '#F2DEC4',
        'image' => '/assets/img/apropos/intro.webp',
        'icone' => 'M3 20l6-10 4 6 3-4 5 8z',
        'liens' => [
            ['Nos valeurs', '/a-propos.php#valeurs'],
            ['Notre histoire', '/a-propos.php#histoire'],
            ['L\'équipe', '/a-propos.php#equipe'],
            ['FAQ', '/a-propos.php#faq'],
        ],
    ],
];

// Les sous-catégories viennent de la base : si tu en ajoutes une, le menu suit tout seul
$sousCategories = db()->query(
    'SELECT c.slug AS categorie, s.nom, s.slug
     FROM sous_categories s JOIN categories c ON c.id = s.id_categorie
     ORDER BY s.id'
);
foreach ($sousCategories as $s) {
    if (isset($menu[$s['categorie']])) {
        $menu[$s['categorie']]['liens'][] = [$s['nom'], '/categorie.php?slug=' . $s['categorie'] . '&sous=' . $s['slug']];
    }
}

// Carte « À la une » : nom, lien et photo du produit, lus en base
foreach ($menu as $cle => $m) {
    $menu[$cle]['photo'] = null;
    $menu[$cle]['lien_une'] = $m['href'];

    if (!empty($m['produit']) && ($produitUne = get_produit($m['produit']))) {
        $menu[$cle]['une'] = $produitUne['nom'];
        $menu[$cle]['lien_une'] = '/produit.php?slug=' . $m['produit'];
        $menu[$cle]['photo'] = image_principale((int) $produitUne['id'])['emplacement'] ?? null;
    } elseif (!empty($m['image']) && is_file($_SERVER['DOCUMENT_ROOT'] . $m['image'])) {
        $menu[$cle]['photo'] = $m['image'];
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?></title>
  <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="nav">
  <div class="wrap nav__inner">
    <a href="/" class="nav__logo"><img src="/assets/img/logo2.svg" alt="Oxygène, retour à l'accueil"></a>

    <nav aria-label="Navigation principale">
      <ul class="nav__links nav__liens" id="nav-liens">
        <?php foreach ($menu as $cle => $m): ?>
          <li class="nav__item--mega">
            <a href="<?= e($m['href']) ?>" <?= $page === $cle ? 'aria-current="page"' : '' ?>><?= e($m['nom']) ?></a>
            <div class="mega">
              <div class="wrap mega__inner">
                <div class="mega__intro">
                  <span class="mega__kicker"><?= e($m['kicker']) ?></span>
                  <strong class="mega__titre"><?= e($m['nom']) ?></strong>
                  <p><?= e($m['texte']) ?></p>
                  <a href="<?= e($m['href']) ?>" class="mega__tout">Tout voir →</a>
                </div>
                <ul class="mega__liste">
                  <?php foreach ($m['liens'] as [$label, $lien]): ?>
                    <li><a href="<?= e($lien) ?>"><?= e($label) ?><span aria-hidden="true">→</span></a></li>
                  <?php endforeach; ?>
                </ul>
                <a href="<?= e($m['lien_une']) ?>" class="mega__une <?= $m['photo'] ? 'mega__une--photo' : '' ?>" style="--teinte: <?= $m['teinte'] ?>">
                  <?php if ($m['photo']): ?>
                    <img src="<?= e($m['photo']) ?>" alt="" loading="lazy">
                  <?php else: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="#AA8A66" stroke-width=".8" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="<?= $m['icone'] ?>"/></svg>
                  <?php endif; ?>
                  <span><small>À la une</small><?= e($m['une']) ?></span>
                </a>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
        <li><a href="/contact.php" <?= $page === 'contact' ? 'aria-current="page"' : '' ?>>Contact</a></li>
        <li class="nav__mobile-seul"><a href="#newsletter">Newsletter</a></li>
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
      <button class="nav__burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-liens">
        <span></span><span></span><span></span>
      </button>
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
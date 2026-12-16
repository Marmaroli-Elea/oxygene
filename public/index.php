<?php
require __DIR__ . '/includes/init.php';
$produits = get_produits([], 3);

$titre = 'Oxygène — Respirer la liberté';
require __DIR__ . '/includes/header.php';

$heroTitre = 'Respirer';
$heroAccent = 'la liberté';
$heroTexte = "Depuis 10 ans, Oxygène accompagne celles et ceux qui choisissent l'aventure, la nature et la liberté.";
$heroBoutons = true;
require __DIR__ . '/includes/hero.php';
?>

<!-- ===== Les incontournables ===== -->
<section class="wrap section">
  <div class="section__head">
    <h2>Les incontournables de la saison</h2>
    <a href="/categorie.php?slug=vetements" class="btn btn--outline">Voir tous les produits</a>
  </div>
  <div class="grille-produits">
    <?php foreach ($produits as $p) { require __DIR__ . '/includes/product-card.php'; } ?>
  </div>
</section>

<!-- ===== Bandeau défilant ===== -->
<div class="bandeau" aria-hidden="true">
  <div class="bandeau__piste">
    <span>Liberté</span><span class="bandeau__sep">
<svg xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 237 202"
     width="58,66"
     height="50">
  <path
    d="M30 169 Q21 168 25 159
       L75 76 Q81 66 88 74
       L136 130 Q140 135 143 130
       Q145 127 141 121
       L133 108 Q130 103 133 96
       L147 36 Q150 26 157 30
       Q161 31 164 39
       L214 158 Q220 169 209 169 Z"
    fill="#B39770"/>
</svg>
</span>
    <span>Bivouac</span><span class="bandeau__sep">
<svg xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 237 202"
     width="58,66"
     height="50">
  <path
    d="M30 169 Q21 168 25 159
       L75 76 Q81 66 88 74
       L136 130 Q140 135 143 130
       Q145 127 141 121
       L133 108 Q130 103 133 96
       L147 36 Q150 26 157 30
       Q161 31 164 39
       L214 158 Q220 169 209 169 Z"
    fill="#B39770"/>
</svg>
</span>
    <span>Promenade</span><span class="bandeau__sep">
<svg xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 237 202"
     width="58,66"
     height="50">
  <path
    d="M30 169 Q21 168 25 159
       L75 76 Q81 66 88 74
       L136 130 Q140 135 143 130
       Q145 127 141 121
       L133 108 Q130 103 133 96
       L147 36 Q150 26 157 30
       Q161 31 164 39
       L214 158 Q220 169 209 169 Z"
    fill="#B39770"/>
</svg>
</span>
    <span>Montagne</span><span class="bandeau__sep">
<svg xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 237 202"
     width="58,66"
     height="50">
  <path
    d="M30 169 Q21 168 25 159
       L75 76 Q81 66 88 74
       L136 130 Q140 135 143 130
       Q145 127 141 121
       L133 108 Q130 103 133 96
       L147 36 Q150 26 157 30
       Q161 31 164 39
       L214 158 Q220 169 209 169 Z"
    fill="#B39770"/>
</svg>
</span>
    <span>Randonnée</span><span class="bandeau__sep">

<svg xmlns="http://www.w3.org/2000/svg"
     viewBox="0 0 237 202"
     width="58,66"
     height="50">
  <path
    d="M30 169 Q21 168 25 159
       L75 76 Q81 66 88 74
       L136 130 Q140 135 143 130
       Q145 127 141 121
       L133 108 Q130 103 133 96
       L147 36 Q150 26 157 30
       Q161 31 164 39
       L214 158 Q220 169 209 169 Z"
    fill="#B39770"/>
    </svg>
    </span>
    </div>
</div>

<section class="wrap section expertise">
  <div class="expertise__visuel">
    <div class="expertise__img expertise__img--1"><!-- <img src="/assets/img/bivouac.webp" alt=""> --></div>
    <div class="expertise__img expertise__img--2"><!-- <img src="/assets/img/atelier.webp" alt=""> --></div>
    <div class="badge-rond" aria-hidden="true">
      <svg viewBox="0 0 150 150"><defs><path id="cercle" d="M75 75 m-56 0 a56 56 0 1 1 112 0 a56 56 0 1 1 -112 0"/></defs><text><textPath href="#cercle">SAVOIR-FAIRE FRANÇAIS · DEPUIS 2016 ·</textPath></text></svg>
      <span>10</span>
    </div>
  </div>

  <div class="expertise__texte">
    <h2>10 ans d'expertise outdoor</h2>
    <p>Née sur les sentiers français, Oxygène conçoit des vêtements et accessoires pensés pour durer. Chaque pièce est testée sur le terrain, par nous et par celles et ceux qui nous font confiance.</p>
    <ol class="points">
      <li><span class="points__num">01</span><div><h3>Savoir-faire français</h3><p>Conçu en France, avec des ateliers partenaires choisis avec soin.</p></div></li>
      <li><span class="points__num">02</span><div><h3>Matériaux de qualité</h3><p>Tissus techniques sélectionnés pour leur résistance et leur confort.</p></div></li>
      <li><span class="points__num">03</span><div><h3>Fabrication durable</h3><p>Moins de pièces, mieux faites, réparables.</p></div></li>
      <li><span class="points__num">04</span><div><h3>La confiance des clients</h3><p>Une communauté fidèle qui grandit avec nous depuis le premier jour.</p></div></li>
    </ol>
    <div class="boutons">
      <a href="/a-propos.php" class="btn btn--dark">Voir notre histoire</a>
      <a href="/contact.php" class="btn btn--outline">Nous contacter</a>
    </div>
  </div>
</section>

<!-- ===== Club fidélité ===== -->
<section class="club">
  <div class="wrap club__inner">

    <div class="club__scene" aria-hidden="true">
      <div class="club__carte">
        <div class="club__face club__face--recto">
          <svg class="club__topo" viewBox="0 0 400 252"><g fill="none" stroke="#AA8A66" stroke-opacity=".35"><path d="M240 252c20-80 90-120 160-110"/><path d="M200 252c20-100 110-160 200-150"/><path d="M160 252c30-130 140-200 240-190"/><path d="M120 252c30-160 170-240 280-230"/></g></svg>
          <span class="club__logo">oxygène club</span>
          <span class="club__bas"><span>MEMBRE EXPLORATEUR</span><strong>2026</strong></span>
        </div>
        <div class="club__face club__face--verso">
          <strong>Vos avantages</strong>
          <span>Points fidélité · Sorties en avant-première · Reprise de vos anciennes pièces</span>
        </div>
      </div>
    </div>

    <div class="club__texte">
      <h2>La fidélité, ça se vit dehors</h2>
      <p>Un programme gratuit qui récompense chaque aventure, que vous soyez avec nous depuis le premier jour ou depuis hier.</p>
      <ol class="club__avantages">
        <li><span class="club__num">1</span>Des points à chaque achat, sortie ou réparation</li>
        <li><span class="club__num">2</span>Les dates des randonnées et des drops en avant-première</li>
        <li><span class="club__num">3</span>La reprise de vos anciennes pièces pour leur offrir une seconde vie</li>
      </ol>
      <a href="/compte.php" class="btn" style="align-self: flex-start">Rejoindre le Club</a>
    </div>

  </div>
</section>

<!-- ===== CTA final ===== -->
<section class="cta">
  <h2 class="cta__titre">Prêt à vivre votre prochaine aventure ?</h2>
  <a href="/compte.php" class="btn btn--dark">Rejoindre Oxygène</a>
  <svg class="cta__montagnes" viewBox="0 0 1440 420" preserveAspectRatio="none" aria-hidden="true">
    <circle cx="720" cy="210" r="120" fill="#D9A984"/>
    <path d="M0 230 L200 120 L380 210 L560 110 L760 230 L960 120 L1160 220 L1340 130 L1440 190 V420 H0Z" fill="#B88A63"/>
    <path d="M0 300 L240 200 L480 290 L720 190 L960 300 L1200 210 L1440 280 V420 H0Z" fill="#6B7330"/>
    <path d="M0 360 L260 280 L520 350 L760 270 L1020 360 L1260 290 L1440 340 V420 H0Z" fill="#40271E"/>
  </svg>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
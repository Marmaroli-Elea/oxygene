<?php
require __DIR__ . '/includes/init.php';

$icones = [
    'qualite' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"><path d="M14 8h20l8 10-18 22L6 18z"/><path d="M6 18h36M18 8l-4 10 10 22 10-22-4-10"/></svg>',
    'durabilite' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"><path d="M20 10l8-4 14 14-4 8z"/><path d="M25 16L8 38a3 3 0 004 4l18-21"/></svg>',
    'aventure' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"><path d="M3 41l14-24 9 14 6-9 13 19z"/><circle cx="36" cy="9" r="4"/></svg>',
    'proximite' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="18" cy="15" r="7"/><path d="M5 41c0-8 6-13 13-13s13 5 13 13"/><circle cx="34" cy="13" r="5"/><path d="M33 25c6 0 11 4 11 11"/></svg>',
];

$reperes = [
    ['Qualité', 'qualite', 'Chaque pièce passe un hiver entier sur le dos de nos testeurs avant d\'arriver en boutique.'],
    ['Durabilité', 'durabilite', 'Matières recyclées, coutures renforcées, et un atelier qui répare au lieu de remplacer.'],
    ['Aventure', 'aventure', 'Pas besoin de viser un sommet : une sortie en forêt après le travail, c\'est déjà partir.'],
    ['Proximité', 'proximite', 'Une équipe basée à Grenoble, des sorties avec le Club et une vraie personne au bout du fil.'],
];

// Du plus récent au plus ancien : on « remonte le temps » en faisant défiler
$frise = [
    ['2026', 'Nouvelle génération', 'Collabs, TikTok et Instagram : la communauté s\'agrandit et rajeunit.'],
    ['2023', 'Le Club Oxygène', 'Programme de fidélité et sorties encadrées partout en France.'],
    ['2021', 'L\'atelier réparation', 'On répare gratuitement les pièces Oxygène, même hors garantie.'],
    ['2019', 'Premières chaussures', 'Les Écrins Mid sont conçues avec un cordonnier de Romans-sur-Isère.'],
    ['2017', 'La Belledonne', 'Notre veste imperméable devient le modèle phare de la marque.'],
    ['2016', 'Un premier sac', 'Tout commence dans un garage de Grenoble, avec un sac à dos cousu main.'],
];

$equipe = [
    ['Claire Fournier', 'Fondatrice', 'claire'],
    ['Mathieu Roux', 'Conception produit', 'mathieu'],
    ['Inès Benali', 'Communauté et sorties', 'ines'],
    ['Julien Perrin', 'Atelier réparation', 'julien'],
];

$faq = [
    ['Où sont conçus vos produits ?', 'Nos produits sont conçus en France par notre équipe, puis fabriqués avec des ateliers partenaires sélectionnés pour leur savoir-faire.'],
    ['Quels sont les délais de livraison ?', 'Comptez 2 à 4 jours ouvrés à domicile ou en point relais. La livraison est offerte dès 200 € d\'achat.'],
    ['Comment retourner un article ?', 'Vous avez 14 jours après réception. Écrivez-nous via la page Contact et nous vous envoyons une étiquette de retour.'],
    ['Comment fonctionne le Club Oxygène ?', 'Chaque euro dépensé vous rapporte 1 point. À 200 points vous devenez Aventurier, à 500 points Sommet.'],
    ['Réparez-vous vraiment les vêtements ?', 'Oui. Fermeture cassée, couture ouverte, accroc : envoyez-nous la pièce, notre atelier s\'en occupe.'],
];

$temoignages = [
    ['Ma première veste Oxygène m\'accompagne depuis presque dix ans. Elle a vu les Pyrénées, l\'Écosse et mes enfants grandir.', 'Catherine M., 54 ans', 'Cliente depuis 2016 · Annecy', 'CM'],
    ['Découverte sur TikTok, adoptée au premier bivouac. Ma polaire Aubrac me suit du campus jusqu\'au Vercors.', 'Lucas B., 22 ans', 'Client depuis 2024 · Lyon', 'LB'],
    ['Avec ma mère, on fait les sorties du Club ensemble. Elle m\'a transmis la marque, je lui ai appris Instagram.', 'Camille R., 27 ans', 'Cliente depuis 2019 · Grenoble', 'CR'],
];

$titre = 'À propos — Oxygène';
$page = 'a-propos';
require __DIR__ . '/includes/header.php';
$heroTitre = 'À propos';
$heroSeed = 11;
require __DIR__ . '/includes/hero.php';
?>

<!-- Intro -->
<section class="wrap section apropos-intro">
  <div class="apropos-intro__visuel">
    <img class="photo" src="/assets/img/intro.webp" alt="Randonneur face aux montagnes">
    <div class="apropos-badge" aria-hidden="true">
      <svg viewBox="0 0 200 200">
        <defs><path id="cercle-badge" d="M100,100 m-76,0 a76,76 0 1,1 152,0 a76,76 0 1,1 -152,0"/></defs>
        <text><textPath href="#cercle-badge" textLength="470">Savoir-faire depuis 2016 · Savoir-faire depuis 2016 ·</textPath></text>
      </svg>
      <span class="apropos-badge__chiffre">10</span>
    </div>
  </div>
  <blockquote class="apropos-intro__citation">
    « On ne vend pas <span class="accent">l'aventure</span>, on la rend possible. Notre rôle, c'est de vous <span class="accent">équiper</span> pour que vous n'ayez plus qu'à partir. »
    <cite>Fondateur d'Oxygène</cite>
  </blockquote>
</section>

<!-- Repères -->
<section class="section reperes" id="valeurs">
  <div class="wrap">
    <h2>Quatre repères, un même cap</h2>
    <div class="reperes__grille">
      <?php foreach ($reperes as $i => [$nom, $icone, $texte]): ?>
        <div class="repere" tabindex="0">
          <div class="repere__inner">
            <div class="repere__face repere__face--recto">
              <div class="repere__haut">
                <span class="repere__num">0<?= $i + 1 ?></span>
                <?= $icones[$icone] ?>
              </div>
              <h3><?= e($nom) ?></h3>
            </div>
            <div class="repere__face repere__face--verso">
              <h3><?= e($nom) ?></h3>
              <p><?= e($texte) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Frise horizontale -->
<section class="section histoire" id="histoire">
  <div class="histoire__intro">
    <h2>D'un premier sac à toute une communauté</h2>
    <p>Oxygène est née en 2016 d'une envie simple : un équipement outdoor fiable, sobre et juste. Faites défiler pour remonter le temps.</p>
  </div>
  <div class="histoire__piste" data-piste tabindex="0" aria-label="Frise chronologique">
    <?php foreach ($frise as [$annee, $titreEtape, $texte]): ?>
      <article class="etape">
        <span class="etape__annee"><?= e($annee) ?></span>
        <div>
          <h3><?= e($titreEtape) ?></h3>
          <p><?= e($texte) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<!-- Équipe -->
<section class="section equipe-section" id="equipe">
  <div class="wrap">
    <h2>Celles et ceux qui font Oxygène</h2>
    <div class="equipe">
      <?php foreach ($equipe as [$nom, $role, $photo]): ?>
        <article class="membre">
          <img class="photo" src="/assets/img/<?= $photo ?>.webp" alt="<?= e($nom) ?>">
          <h3><?= e($nom) ?></h3>
          <p><?= e($role) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="wrap section faq-bloc" id="faq">
  <div class="faq-bloc__intro">
    <h2>Vos questions,<br>nos réponses</h2>
    <p>Vous ne trouvez pas votre réponse ? Notre équipe vous répond.</p>
    <a href="/contact.php" class="btn btn--small">Nous contacter</a>
  </div>
  <div class="faq">
    <?php foreach ($faq as $i => [$question, $reponse]): ?>
      <details name="faq" <?= $i === 0 ? 'open' : '' ?>>
        <summary><?= e($question) ?></summary>
        <p><?= e($reponse) ?></p>
      </details>
    <?php endforeach; ?>
  </div>
</section>

<!-- Communauté -->
<section class="section communaute-section">
  <div class="communaute__defile" aria-hidden="true">
    <span>#ExplorezAutrement</span><span>#ExplorezAutrement</span>
  </div>
  <div class="wrap communaute">
    <div class="communaute__texte">
      <h2>L'aventure se vit ensemble</h2>
      <p>Voyages, bivouacs, levers de soleil partagés : publiez vos sorties avec #ExplorezAutrement sur Instagram et TikTok. Les meilleures apparaissent ici.</p>
      <div class="communaute__boutons">
        <a href="#" class="btn btn--light btn--small">Suivre sur Instagram</a>
        <a href="#" class="btn btn--outline btn--small">Suivre sur TikTok</a>
      </div>
    </div>
    <div class="telephones" aria-hidden="true">
      <div class="telephone telephone--1"><img src="/assets/img/post-1.webp" alt="post Instagram"></div>
      <div class="telephone telephone--2"><img src="/assets/img/post-2.webp" alt="post Instagram"></div>
      <div class="telephone telephone--3"><img src="/assets/img/post-3.webp" alt="post Instagram"></div>
    </div>
  </div>
</section>

<!-- Témoignages -->
<section class="wrap section temoignages" data-temoignages>
  <div class="temoignages__intro">
    <h2>Deux générations,<br>une même piste</h2>
    <p>Clients de la première heure et jeunes aventuriers racontent leur Oxygène.</p>
    <div class="temoignages__nav">
      <button type="button" class="rond" data-prec aria-label="Témoignage précédent">←</button>
      <button type="button" class="rond rond--plein" data-suiv aria-label="Témoignage suivant">→</button>
      <span data-compteur aria-live="polite">1 / <?= count($temoignages) ?></span>
    </div>
  </div>
  <div class="temoignages__pile">
    <?php foreach ($temoignages as $i => [$texte, $nom, $infos, $initiales]): ?>
      <figure class="temoignage <?= $i === 0 ? 'is-actif' : '' ?>">
        <blockquote>“<?= e($texte) ?>”</blockquote>
        <figcaption>
          <span class="temoignage__avatar"><?= e($initiales) ?></span>
          <span><strong><?= e($nom) ?></strong><small><?= e($infos) ?></small></span>
        </figcaption>
      </figure>
    <?php endforeach; ?>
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

<script src="/assets/js/apropos.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
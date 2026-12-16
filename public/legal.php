<?php
require __DIR__ . '/includes/init.php';

$sommaire = [
    'cgu' => 'CGU',
    'cgv' => 'CGV',
    'mentions' => 'Mentions légales',
    'confidentialite' => 'Confidentialité',
    'cookies' => 'Gestion des cookies',
];

$mentions = [
    'Éditeur du site' => 'Oxygène SAS, au capital de 50 000 €',
    'Siège social' => '12 rue des Alpes, 38000 Grenoble',
    'Immatriculation' => 'RCS Grenoble 812 345 678 · TVA FR 12 812345678',
    'Directrice de la publication' => 'Claire Fournier',
    'Hébergeur' => 'Hébergement local (Docker) dans le cadre d\'un projet étudiant',
    'Contact' => 'contact@oxygene.fr · 01 23 45 67 89',
];

$titre = 'Informations légales — Oxygène';
$page = 'legal';
require __DIR__ . '/includes/header.php';
$heroTitre = 'Informations';
$heroAccent = 'légales';
$heroTexte = 'CGU, CGV, mentions légales et préférences cookies. Dernière mise à jour : 16 décembre 2026.';
$heroSeed = 31;
require __DIR__ . '/includes/hero.php';
?>

<div class="wrap section legal">
  <nav class="legal__sommaire" aria-label="Sommaire">
    <?php foreach ($sommaire as $ancre => $nom): ?>
      <a href="#<?= $ancre ?>" data-lien="<?= $ancre ?>"><?= e($nom) ?></a>
    <?php endforeach; ?>
    <a href="/contact.php" class="legal__contact">Contact →</a>
  </nav>

  <div class="legal__contenu">
    <section id="cgu" class="legal__carte">
      <h2>Conditions générales d'utilisation</h2>
      <h3>1. Objet</h3>
      <p>Les présentes conditions encadrent l'utilisation du site Oxygène. En naviguant sur le site, vous les acceptez sans réserve.</p>
      <h3>2. Accès au site et compte client</h3>
      <p>Le site est accessible gratuitement. La création d'un compte est nécessaire pour suivre vos commandes et cumuler des points de fidélité. Vous êtes responsable de la confidentialité de votre mot de passe. Oxygène peut suspendre un compte en cas d'usage frauduleux.</p>
      <h3>3. Propriété intellectuelle</h3>
      <p>Les textes, le logo, les visuels et la marque Oxygène sont protégés. Toute reproduction, même partielle, sans autorisation écrite est interdite.</p>
    </section>

    <section id="cgv" class="legal__carte">
      <h2>Conditions générales de vente</h2>
      <h3>1. Commandes et prix</h3>
      <p>Les prix sont indiqués en euros, toutes taxes comprises (TVA 20 %). La commande est validée après confirmation du paiement. Les produits sont proposés dans la limite des stocks disponibles.</p>
      <h3>2. Livraison</h3>
      <p>Livraison en France métropolitaine sous 2 à 4 jours ouvrés : à domicile (6,90 €), en point relais (3,90 €) ou retrait gratuit en boutique. La livraison est offerte dès 200 € d'achat.</p>
      <h3>3. Droit de rétractation et retours</h3>
      <p>Vous disposez de 14 jours après réception pour nous retourner un article non porté, dans son état d'origine. Le remboursement intervient sous 14 jours après réception du retour.</p>
      <h3>4. Garanties</h3>
      <p>Tous nos produits bénéficient de la garantie légale de conformité (2 ans) et de la garantie contre les vices cachés. Notre atelier répare en plus vos pièces Oxygène, même après la garantie.</p>
    </section>

    <section id="mentions" class="legal__carte">
      <h2>Mentions légales</h2>
      <dl class="legal__grille">
        <?php foreach ($mentions as $label => $valeur): ?>
          <div>
            <dt><?= e($label) ?></dt>
            <dd><?= e($valeur) ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>
      <p class="legal__note">Site réalisé dans le cadre d'un projet étudiant (MyDigitalSchool). Oxygène est une marque fictive : aucune commande n'est expédiée et aucun paiement n'est encaissé.</p>
    </section>

    <section id="confidentialite" class="legal__carte">
      <h2>Politique de confidentialité</h2>
      <h3>1. Données collectées</h3>
      <p>Compte : nom, prénom, e-mail, mot de passe (chiffré, jamais stocké en clair). Commande : adresse, téléphone, e-mail. Paiement : seuls les 4 derniers chiffres de la carte sont conservés. Newsletter et contact : e-mail, nom et message.</p>
      <h3>2. Utilisation</h3>
      <p>Vos données servent uniquement à traiter vos commandes, gérer votre compte et vos points, vous envoyer la newsletter si vous l'avez demandée et répondre à vos messages. Elles ne sont ni vendues ni cédées.</p>
      <h3>3. Durée de conservation</h3>
      <p>Compte : jusqu'à sa suppression. Commandes : 10 ans (obligation comptable). Messages : 1 an. Newsletter : jusqu'à la désinscription.</p>
      <h3>4. Vos droits</h3>
      <p>Conformément au RGPD, vous pouvez accéder à vos données, les rectifier, les supprimer ou vous opposer à leur traitement en écrivant à contact@oxygene.fr. Vous pouvez aussi saisir la CNIL.</p>
    </section>

    <section id="cookies" class="legal__carte">
      <h2>Gestion des cookies</h2>
      <p>Le site n'utilise qu'un seul cookie, indispensable à son fonctionnement. Aucun cookie publicitaire ou de mesure d'audience n'est déposé, donc aucun consentement n'est nécessaire.</p>
      <div class="legal__cookie">
        <div>
          <strong>PHPSESSID</strong>
          <span>Garde votre panier et votre connexion. Supprimé à la fermeture du navigateur.</span>
        </div>
        <span class="legal__pastille">Essentiel · toujours actif</span>
      </div>
      <p>Les polices sont hébergées sur le site : aucune donnée n'est envoyée à Google.</p>
    </section>
  </div>
</div>

<script src="/assets/js/legal.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
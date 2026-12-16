<?php
require __DIR__ . '/includes/init.php';

$sujets = ['Question sur un produit', 'Suivi de commande', 'Retour ou réparation', 'Sorties et événements', 'Autre demande'];
$erreurs = [];
$v = ['nom' => '', 'email' => '', 'sujet' => $sujets[0], 'commande' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $cle => $_) { $v[$cle] = trim($_POST[$cle] ?? ''); }

    // Anti-spam : ce champ est caché aux humains, seuls les robots le remplissent
    if (!empty($_POST['site_web'])) redirect('/contact.php');

    if ($v['nom'] === '') $erreurs['nom'] = 'Indiquez votre nom.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $erreurs['email'] = 'Adresse e-mail invalide.';
    if (!in_array($v['sujet'], $sujets, true)) $erreurs['sujet'] = 'Choisissez un sujet.';
    if (mb_strlen($v['message']) < 10) $erreurs['message'] = 'Votre message est un peu court (10 caractères minimum).';
    if (empty($_POST['rgpd'])) $erreurs['rgpd'] = 'Merci d\'accepter l\'utilisation de vos données pour vous répondre.';

    if (!$erreurs) {
        $message = $v['message'] . ($v['commande'] !== '' ? "\n\nN° de commande : " . $v['commande'] : '');
        db()->prepare('INSERT INTO messages_contact (nom, email, sujet, message) VALUES (?, ?, ?, ?)')
            ->execute([$v['nom'], $v['email'], $v['sujet'], $message]);
        flash('Message bien reçu ! Nous vous répondons sous 48 h.');
        redirect('/contact.php');
    }
}

$titre = 'Contact — Oxygène';
$page = 'contact';
require __DIR__ . '/includes/header.php';
$heroTitre = 'Contact';
$heroSeed = 23;
require __DIR__ . '/includes/hero.php';
?>

<section class="wrap section contact">
  <div class="carte-blanche">
    <form method="post" class="formulaire" novalidate>
      <?= csrf_field() ?>
      <h2>Formulaire de contact</h2>

      <div class="formulaire__grille">
        <?php champ('nom', 'Prénom et nom', $v['nom'], $erreurs, 'text', 'name'); ?>
        <?php champ('email', 'Adresse e-mail', $v['email'], $erreurs, 'email', 'email'); ?>

        <label class="champ <?= isset($erreurs['sujet']) ? 'champ--erreur' : '' ?>">Sujet
          <select name="sujet">
            <?php foreach ($sujets as $s): ?>
              <option <?= $v['sujet'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <?php champ('commande', 'N° de commande (facultatif)', $v['commande'], $erreurs); ?>

        <label class="champ champ--large <?= isset($erreurs['message']) ? 'champ--erreur' : '' ?>">Votre message
          <textarea name="message" rows="6"><?= e($v['message']) ?></textarea>
          <?php if (isset($erreurs['message'])): ?><span class="erreur" role="alert"><?= e($erreurs['message']) ?></span><?php endif; ?>
        </label>
      </div>

      <!-- Champ piège anti-spam, invisible -->
      <div class="sr-only" aria-hidden="true">
        <label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off"></label>
      </div>

      <label class="case <?= isset($erreurs['rgpd']) ? 'champ--erreur' : '' ?>">
        <input type="checkbox" name="rgpd" value="1">
        J'accepte que mes données soient utilisées pour répondre à ma demande (<a href="/legal.php#confidentialite">politique de confidentialité</a>).
      </label>
      <?php if (isset($erreurs['rgpd'])): ?><p class="erreur" role="alert"><?= e($erreurs['rgpd']) ?></p><?php endif; ?>

      <button type="submit" class="btn" style="align-self: flex-start">Envoyer le message</button>
    </form>
  </div>

  <aside class="contact__infos">
    <div class="contact__joindre">
      <h2>Nous joindre</h2>
      <p class="contact__ligne">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7l8 6 8-6"/></svg>
        <span><strong>E-mail</strong><a href="mailto:contact@oxygene.fr">contact@oxygene.fr</a></span>
      </p>
      <p class="contact__ligne">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2" stroke-linejoin="round"/></svg>
        <span><strong>Téléphone</strong><a href="tel:+33123456789">01 23 45 67 89</a></span>
      </p>
    </div>
    <a href="/a-propos.php#faq" class="contact__faq">
      <span><strong>Une réponse rapide ?</strong>Consultez notre FAQ</span>
      <span class="contact__fleche" aria-hidden="true">→</span>
    </a>
  </aside>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
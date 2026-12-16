<?php
require __DIR__ . '/includes/init.php';

$lignes = panier_lignes();
if (!$lignes) redirect('/panier.php');

$modes = modes_livraison();
$etape = $_GET['etape'] ?? 'infos';
if (!in_array($etape, ['infos', 'paiement', 'verification'], true)) $etape = 'infos';
$cmd = $_SESSION['commande'] ?? [];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    if ($etape === 'infos') {
        $infos = [];
        foreach (['prenom', 'nom', 'email', 'telephone', 'rue', 'code_postal', 'ville'] as $champ) {
            $infos[$champ] = trim($_POST[$champ] ?? '');
        }
        $infos['mode'] = isset($modes[$_POST['mode'] ?? '']) ? $_POST['mode'] : 'domicile';

        if ($infos['prenom'] === '') $erreurs['prenom'] = 'Indiquez votre prénom.';
        if ($infos['nom'] === '') $erreurs['nom'] = 'Indiquez votre nom.';
        if (!filter_var($infos['email'], FILTER_VALIDATE_EMAIL)) $erreurs['email'] = 'Adresse e-mail invalide.';
        if ($infos['rue'] === '') $erreurs['rue'] = 'Indiquez votre adresse.';
        if (!preg_match('/^\d{5}$/', $infos['code_postal'])) $erreurs['code_postal'] = 'Code postal à 5 chiffres.';
        if ($infos['ville'] === '') $erreurs['ville'] = 'Indiquez votre ville.';

        $cmd['infos'] = $infos;
        $_SESSION['commande'] = $cmd;
        if (!$erreurs) redirect('/commande.php?etape=paiement');
    }

    if ($etape === 'paiement') {
        $paiement = [
            'titulaire' => trim($_POST['titulaire'] ?? ''),
            'derniers_chiffres' => $_POST['derniers_chiffres'] ?? '',
        ];
        if ($paiement['titulaire'] === '') $erreurs['titulaire'] = 'Nom du titulaire requis.';
        if (!preg_match('/^\d{4}$/', $paiement['derniers_chiffres'])) $erreurs['carte'] = 'Vérifiez les informations de la carte.';
        if (!$erreurs) {
            $cmd['paiement'] = $paiement;
            $_SESSION['commande'] = $cmd;
            redirect('/commande.php?etape=verification');
        }
    }

    if ($etape === 'verification') {
        if (empty($_POST['cgv'])) {
            $erreurs['cgv'] = 'Merci d\'accepter les conditions générales de vente.';
        } elseif (!empty($cmd['infos']) && !empty($cmd['paiement'])) {
            try {
                $ref = creer_commande($lignes, $cmd['infos'], $cmd['paiement']);
                unset($_SESSION['panier'], $_SESSION['commande']);
                $_SESSION['derniere_commande'] = $ref;
                redirect('/confirmation.php');
            } catch (RuntimeException $e) {
                flash($e->getMessage());
                redirect('/panier.php');
            }
        }
    }
}

// On ne peut pas sauter une étape
if ($etape !== 'infos' && empty($cmd['infos'])) redirect('/commande.php');
if ($etape === 'verification' && empty($cmd['paiement'])) redirect('/commande.php?etape=paiement');

$infos = $cmd['infos'] ?? ['prenom' => '', 'nom' => '', 'email' => '', 'telephone' => '', 'rue' => '', 'code_postal' => '', 'ville' => '', 'mode' => 'domicile'];
$sousTotal = panier_total($lignes);
$frais = frais_livraison($sousTotal, $infos['mode']);
$total = $sousTotal + $frais;
$nb = array_sum(array_column($lignes, 'quantite'));

$titres = ['infos' => 'Vos informations', 'paiement' => 'Paiement', 'verification' => 'Vérification'];
$titre = $titres[$etape] . ' — Oxygène';
require __DIR__ . '/includes/header.php';
$heroTitre = $titres[$etape];
$heroSeed = 7;
require __DIR__ . '/includes/hero.php';
$etapeIndex = ['infos' => 1, 'paiement' => 2, 'verification' => 3][$etape];
require __DIR__ . '/includes/etapes.php';

// petite fonction locale pour afficher un champ avec son erreur
function champ(string $nom, string $label, string $valeur, array $erreurs, string $type = 'text', string $autocomplete = 'off', string $classe = ''): void { ?>
  <label class="champ <?= $classe ?> <?= isset($erreurs[$nom]) ? 'champ--erreur' : '' ?>">
    <?= e($label) ?>
    <input type="<?= $type ?>" name="<?= $nom ?>" value="<?= e($valeur) ?>" autocomplete="<?= $autocomplete ?>" <?= isset($erreurs[$nom]) ? 'aria-invalid="true"' : '' ?>>
    <?php if (isset($erreurs[$nom])): ?><span class="erreur" role="alert"><?= e($erreurs[$nom]) ?></span><?php endif; ?>
  </label>
<?php }
?>

<section class="wrap section panier">
  <div class="carte-blanche">

  <?php if ($etape === 'infos'): ?>
    <form method="post" class="formulaire" novalidate>
      <?= csrf_field() ?>
      <h2>Vos informations</h2>
      <div class="formulaire__grille">
        <?php champ('prenom', 'Prénom', $infos['prenom'], $erreurs, 'text', 'given-name'); ?>
        <?php champ('nom', 'Nom', $infos['nom'], $erreurs, 'text', 'family-name'); ?>
        <?php champ('email', 'Adresse e-mail', $infos['email'], $erreurs, 'email', 'email'); ?>
        <?php champ('telephone', 'Téléphone (facultatif)', $infos['telephone'], $erreurs, 'tel', 'tel'); ?>
        <?php champ('rue', 'Adresse', $infos['rue'], $erreurs, 'text', 'street-address', 'champ--large'); ?>
        <?php champ('code_postal', 'Code postal', $infos['code_postal'], $erreurs, 'text', 'postal-code'); ?>
        <?php champ('ville', 'Ville', $infos['ville'], $erreurs, 'text', 'address-level2'); ?>
      </div>

      <h2>Mode de livraison</h2>
      <div class="modes">
        <?php foreach ($modes as $cle => $m): ?>
          <label class="mode">
            <input type="radio" name="mode" value="<?= $cle ?>" <?= $infos['mode'] === $cle ? 'checked' : '' ?>>
            <span class="mode__texte"><strong><?= e($m['label']) ?></strong><small><?= e($m['delai']) ?></small></span>
            <span class="mode__prix"><?= $sousTotal >= 200 || $m['prix'] == 0 ? 'Offert' : prix($m['prix']) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
      <button type="submit" class="btn">Continuer vers le paiement</button>
    </form>

  <?php elseif ($etape === 'paiement'): ?>
    <form method="post" class="formulaire" id="form-paiement" novalidate>
      <?= csrf_field() ?>
      <h2>Coordonnées bancaires</h2>

      <div class="carte3d" aria-hidden="true">
        <div class="carte3d__inner" id="carte3d">
          <div class="carte3d__face">
            <span class="carte3d__logo">oxygène</span>
            <span class="carte3d__numero" id="apercu-numero">•••• •••• •••• ••••</span>
            <span class="carte3d__bas"><span id="apercu-nom">NOM DU TITULAIRE</span><span id="apercu-exp">MM/AA</span></span>
          </div>
          <div class="carte3d__dos"><span class="carte3d__bande"></span><span class="carte3d__cvc" id="apercu-cvc">•••</span></div>
        </div>
      </div>

      <div class="formulaire__grille">
        <?php champ('titulaire', 'Titulaire de la carte', $cmd['paiement']['titulaire'] ?? '', $erreurs, 'text', 'cc-name', 'champ--large'); ?>
        <!-- Ces 3 champs n'ont PAS d'attribut name : ils ne sont jamais envoyés au serveur -->
        <label class="champ champ--large">Numéro de carte
          <input type="text" id="carte-numero" inputmode="numeric" autocomplete="cc-number" placeholder="1234 5678 9012 3456" maxlength="19">
        </label>
        <label class="champ">Expiration
          <input type="text" id="carte-exp" inputmode="numeric" autocomplete="cc-exp" placeholder="MM/AA" maxlength="5">
        </label>
        <label class="champ">Cryptogramme (CVC)
          <input type="text" id="carte-cvc" inputmode="numeric" autocomplete="cc-csc" placeholder="123" maxlength="4">
        </label>
      </div>
      <input type="hidden" name="derniers_chiffres" id="derniers-chiffres">
      <p class="erreur" id="erreur-carte" role="alert"><?= e($erreurs['carte'] ?? '') ?></p>
      <p class="note">Paiement simulé pour la démonstration : seuls les 4 derniers chiffres sont conservés, jamais le numéro complet.</p>
      <button type="submit" class="btn">Vérifier ma commande</button>
      <a href="/commande.php" class="lien">← Modifier mes informations</a>
    </form>

  <?php else: ?>
    <form method="post" class="formulaire" id="form-verif">
      <?= csrf_field() ?>
      <h2>Vérifiez votre commande</h2>
      <div class="verif">
        <div><h3>Coordonnées</h3><p><?= e($infos['prenom'] . ' ' . $infos['nom']) ?><br><?= e($infos['email']) ?><?= $infos['telephone'] ? '<br>' . e($infos['telephone']) : '' ?></p><a href="/commande.php" class="lien">Modifier</a></div>
        <div><h3>Livraison</h3><p><?= e($modes[$infos['mode']]['label']) ?><br><?= e($infos['rue']) ?><br><?= e($infos['code_postal'] . ' ' . $infos['ville']) ?></p><a href="/commande.php" class="lien">Modifier</a></div>
        <div><h3>Paiement</h3><p>Carte •••• <?= e($cmd['paiement']['derniers_chiffres']) ?><br><?= e($cmd['paiement']['titulaire']) ?></p><a href="/commande.php?etape=paiement" class="lien">Modifier</a></div>
        <div><h3>Articles</h3><p><?php foreach ($lignes as $l): ?><?= e($l['nom']) ?> (<?= e($l['couleur']) ?><?= $l['taille'] !== 'Unique' ? ' · ' . e($l['taille']) : '' ?>) × <?= (int) $l['quantite'] ?><br><?php endforeach; ?></p><a href="/panier.php" class="lien">Modifier</a></div>
      </div>
      <label class="case <?= isset($erreurs['cgv']) ? 'champ--erreur' : '' ?>">
        <input type="checkbox" name="cgv" value="1">
        J'accepte les <a href="/legal.php#cgv" target="_blank">conditions générales de vente</a>.
      </label>
      <?php if (isset($erreurs['cgv'])): ?><p class="erreur" role="alert"><?= e($erreurs['cgv']) ?></p><?php endif; ?>
      <button type="submit" class="btn">Valider le paiement</button>

      <dialog class="modale" id="modale-paiement">
        <h2>Validez votre paiement</h2>
        <p>Confirmez le paiement de <strong><?= prix($total) ?></strong> à Oxygène avec la carte •••• <?= e($cmd['paiement']['derniers_chiffres']) ?>.</p>
        <button type="button" class="btn" id="confirmer-paiement">Valider le paiement</button>
        <button type="button" class="lien" id="annuler-paiement">Annuler</button>
        <p class="modale__attente" id="paiement-en-cours" hidden>Paiement en cours…</p>
      </dialog>
    </form>
  <?php endif; ?>
  </div>

  <aside class="recap">
    <h2>Récapitulatif</h2>
    <?php foreach ($lignes as $l): ?>
      <p class="recap__ligne"><span><?= e($l['nom']) ?> × <?= (int) $l['quantite'] ?></span><span><?= prix($l['total']) ?></span></p>
    <?php endforeach; ?>
    <p class="recap__ligne"><span>Sous-total (<?= $nb ?> article<?= $nb > 1 ? 's' : '' ?>)</span><span><?= prix($sousTotal) ?></span></p>
    <p class="recap__ligne"><span>Livraison</span><span><?= $frais == 0 ? 'Offerte' : prix($frais) ?></span></p>
    <p class="recap__total"><span>Total</span><span><?= prix($total) ?></span></p>
    <p class="recap__info">Paiement sécurisé · Retour sous 30 jours</p>
  </aside>
</section>

<script src="/assets/js/commande.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
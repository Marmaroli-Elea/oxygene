<?php
require __DIR__ . '/includes/init.php';

$erreurs = [];
$succes = '';

/* ===== Traitement des formulaires ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';

    if ($action === 'connexion') {
        $s = db()->prepare('SELECT id, mot_de_passe_hash FROM clients WHERE email = ?');
        $s->execute([trim($_POST['email'] ?? '')]);
        $c = $s->fetch();
        if ($c && password_verify($_POST['mot_de_passe'] ?? '', $c['mot_de_passe_hash'])) {
            session_regenerate_id(true);           // sécurité : nouvel identifiant de session
            $_SESSION['client_id'] = (int) $c['id'];
            redirect('/compte.php');
        }
        $erreurs['connexion'] = 'E-mail ou mot de passe incorrect.';
    }
        

    if ($action === 'inscription') {
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $mdp = $_POST['mot_de_passe'] ?? '';

        if ($prenom === '') $erreurs['prenom'] = 'Indiquez votre prénom.';
        if ($nom === '') $erreurs['nom'] = 'Indiquez votre nom.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = 'Adresse e-mail invalide.';
        if (strlen($mdp) < 8) $erreurs['mot_de_passe'] = '8 caractères minimum.';

        if (!$erreurs) {
            $s = db()->prepare('SELECT id FROM clients WHERE email = ?');
            $s->execute([$email]);
            if ($s->fetch()) {
                $erreurs['email'] = 'Un compte existe déjà avec cette adresse.';
            } else {
                db()->prepare('INSERT INTO clients (email, mot_de_passe_hash, prenom, nom, accepte_pub) VALUES (?, ?, ?, ?, ?)')
                    ->execute([$email, password_hash($mdp, PASSWORD_DEFAULT), $prenom, $nom, !empty($_POST['accepte_pub']) ? 1 : 0]);
                session_regenerate_id(true);
                $_SESSION['client_id'] = (int) db()->lastInsertId();
                flash('Bienvenue dans le Club Oxygène !');
                redirect('/compte.php');
            }
        }
    }

    if ($action === 'infos' && client_connecte()) {
        $d = [];
        foreach (['prenom', 'nom', 'telephone', 'rue_livraison', 'code_postal_livraison', 'ville_livraison'] as $champ) {
            $d[$champ] = trim($_POST[$champ] ?? '');
        }
        if ($d['prenom'] === '') $erreurs['prenom'] = 'Indiquez votre prénom.';
        if ($d['nom'] === '') $erreurs['nom'] = 'Indiquez votre nom.';
        if ($d['code_postal_livraison'] !== '' && !preg_match('/^\d{5}$/', $d['code_postal_livraison'])) $erreurs['code_postal_livraison'] = 'Code postal à 5 chiffres.';

        // Changement de mot de passe (facultatif)
        $nouveau = $_POST['nouveau_mdp'] ?? '';
        if ($nouveau !== '') {
            if (!password_verify($_POST['mdp_actuel'] ?? '', client_connecte()['mot_de_passe_hash'])) $erreurs['mdp_actuel'] = 'Mot de passe actuel incorrect.';
            if (strlen($nouveau) < 8) $erreurs['nouveau_mdp'] = '8 caractères minimum.';
        }

            if ($action === 'mdp' && client_connecte()) {
        $nouveau = $_POST['nouveau_mdp'] ?? '';
        if (!password_verify($_POST['mdp_actuel'] ?? '', client_connecte()['mot_de_passe_hash'])) $erreurs['mdp_actuel'] = 'Mot de passe actuel incorrect.';
        if (strlen($nouveau) < 8) $erreurs['nouveau_mdp'] = '8 caractères minimum.';
        if (!$erreurs) {
            db()->prepare('UPDATE clients SET mot_de_passe_hash = ? WHERE id = ?')->execute([password_hash($nouveau, PASSWORD_DEFAULT), $_SESSION['client_id']]);
            flash('Votre mot de passe a été modifié.');
            redirect('/compte.php?onglet=infos');
        }
    }

        if (!$erreurs) {
            db()->prepare('UPDATE clients SET prenom = ?, nom = ?, telephone = ?, rue_livraison = ?, code_postal_livraison = ?, ville_livraison = ?, accepte_pub = ? WHERE id = ?')
                ->execute([$d['prenom'], $d['nom'], $d['telephone'] ?: null, $d['rue_livraison'] ?: null, $d['code_postal_livraison'] ?: null, $d['ville_livraison'] ?: null, !empty($_POST['accepte_pub']) ? 1 : 0, $_SESSION['client_id']]);
            if ($nouveau !== '') {
                db()->prepare('UPDATE clients SET mot_de_passe_hash = ? WHERE id = ?')->execute([password_hash($nouveau, PASSWORD_DEFAULT), $_SESSION['client_id']]);
            }
            flash('Vos informations ont été enregistrées.');
            redirect('/compte.php?onglet=infos');
        }
    }
}

$client = client_connecte();
$onglet = ($_GET['onglet'] ?? '') === 'infos' ? 'infos' : 'commandes';

if ($client) {
    $s = db()->prepare("
        SELECT c.id, c.reference, c.date_commande, c.total_ttc, e.statut AS statut_exp,
               (SELECT SUM(quantite) FROM lignes_commande WHERE id_commande = c.id) AS nb
        FROM commandes c
        LEFT JOIN expeditions e ON e.id_commande = c.id
        WHERE c.id_client = ?
        ORDER BY c.date_commande DESC
    ");
    $s->execute([$client['id']]);
    $commandes = $s->fetchAll();

    $lignesParCommande = [];
    if ($commandes) {
        $ids = array_column($commandes, 'id');
        $s = db()->prepare('SELECT id_commande, nom_produit, quantite FROM lignes_commande WHERE id_commande IN (' . implode(',', array_fill(0, count($ids), '?')) . ')');
        $s->execute($ids);
        foreach ($s->fetchAll() as $l) { $lignesParCommande[$l['id_commande']][] = $l; }
    }
}

$titre = 'Mon compte — Oxygène';
require __DIR__ . '/includes/header.php';
$heroSeed = 29;

if ($client) {
    // Points : 1 € dépensé = 1 point
    $s = db()->prepare("SELECT COALESCE(SUM(total_ttc), 0) FROM commandes WHERE id_client = ? AND statut <> 'annulee'");
    $s->execute([$client['id']]);
    $points = (int) floor($s->fetchColumn());

    $paliers = [[0, 'Explorateur'], [200, 'Aventurier'], [500, 'Sommet']];
    $palier = 'Explorateur';
    $prochain = null;
    foreach ($paliers as $k => [$seuil, $nomPalier]) {
        if ($points >= $seuil) { $palier = $nomPalier; $prochain = $paliers[$k + 1] ?? null; }
    }
    $progression = $prochain ? min(100, round($points / $prochain[0] * 100)) : 100;

    $heroTitre = 'Bonjour';
    $heroAccent = $client['prenom'] . ',';

    ob_start(); ?>
    <div class="club__scene" aria-label="Carte Club Oxygène : <?= $points ?> points, palier <?= e($palier) ?>">
      <div class="club__carte">
        <div class="club__face club__face--recto">
          <svg class="club__topo" viewBox="0 0 400 252" aria-hidden="true"><g fill="none" stroke="#AA8A66" stroke-opacity=".35"><path d="M240 252c20-80 90-120 160-110"/><path d="M200 252c20-100 110-160 200-150"/><path d="M160 252c30-130 140-200 240-190"/><path d="M120 252c30-160 170-240 280-230"/></g></svg>
          <span class="club__logo">oxygène club</span>
          <span class="club__points"><?= $points ?> <small>points</small></span>
          <span class="club__bas">
            <span><?= e(mb_strtoupper($client['prenom'] . ' ' . $client['nom'])) ?><br>MEMBRE <?= e(mb_strtoupper($palier)) ?></span>
            <strong><?= date('Y', strtotime($client['date_creation'])) ?></strong>
          </span>
        </div>
        <div class="club__face club__face--verso">
          <?php if ($prochain): ?>
            <strong>Prochain palier : <?= e($prochain[1]) ?></strong>
            <span class="club__jauge"><span style="width: <?= $progression ?>%"></span></span>
            <span>Encore <?= $prochain[0] - $points ?> points · 1 € dépensé = 1 point</span>
          <?php else: ?>
            <strong>Vous avez atteint le Sommet !</strong>
            <span>Merci pour votre fidélité.</span>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php $heroAside = ob_get_clean();
} else {
    $heroTitre = 'Mon compte';
}

require __DIR__ . '/includes/hero.php';
?>

<?php if (!$client): ?>
<!-- ===== Visiteur : connexion + inscription ===== -->
<section class="wrap section auth">
  <div class="carte-blanche">
    <form method="post" class="formulaire">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="connexion">
      <h2>Se connecter</h2>
      <?php if (isset($erreurs['connexion'])): ?><p class="erreur" role="alert"><?= e($erreurs['connexion']) ?></p><?php endif; ?>
      <label class="champ">Adresse e-mail<input type="email" name="email" autocomplete="email" required></label>
      <label class="champ">Mot de passe<input type="password" name="mot_de_passe" autocomplete="current-password" required></label>
      <button type="submit" class="btn">Se connecter</button>
    </form>
  </div>

  <div class="carte-blanche">
    <form method="post" class="formulaire" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="inscription">
      <h2>Rejoindre le Club Oxygène</h2>
      <div class="formulaire__grille">
        <?php champ('prenom', 'Prénom', $_POST['prenom'] ?? '', $erreurs, 'text', 'given-name'); ?>
        <?php champ('nom', 'Nom', $_POST['nom'] ?? '', $erreurs, 'text', 'family-name'); ?>
        <?php champ('email', 'Adresse e-mail', ($_POST['action'] ?? '') === 'inscription' ? ($_POST['email'] ?? '') : '', $erreurs, 'email', 'email', 'champ--large'); ?>
        <?php champ('mot_de_passe', 'Mot de passe (8 caractères minimum)', '', $erreurs, 'password', 'new-password', 'champ--large'); ?>
      </div>
      <label class="case"><input type="checkbox" name="accepte_pub" value="1"> Recevoir la newsletter Oxygène</label>
      <button type="submit" class="btn btn--dark">Créer mon compte</button>
    </form>
  </div>
</section>

<?php else: ?>
<!-- ===== Client connecté ===== -->
<section class="wrap section compte">
  <nav class="compte__menu" aria-label="Mon compte">
    <a href="/compte.php" <?= $onglet === 'commandes' ? 'aria-current="page"' : '' ?>>
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 8h14l-1.2 12H6.2L5 8z" stroke-linejoin="round"/><path d="M9 8V6a3 3 0 016 0v2"/></svg>
      Commandes passées
    </a>
    <a href="/compte.php?onglet=infos" <?= $onglet === 'infos' ? 'aria-current="page"' : '' ?>>
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6" stroke-linecap="round"/></svg>
      Informations du compte
    </a>
    <form action="/deconnexion.php" method="post">
      <?= csrf_field() ?>
      <button type="submit">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Se déconnecter
      </button>
    </form>
  </nav>

  <div class="compte__contenu">
  <?php if ($onglet === 'commandes'): ?>
    <h2>Commandes passées</h2>
    <?php if (!$commandes): ?>
      <div class="carte-blanche">
        <p>Vous n'avez pas encore passé de commande.</p>
        <a href="/categorie.php?slug=vetements" class="btn">Découvrir les produits</a>
      </div>
    <?php endif; ?>
    <?php foreach ($commandes as $c): [$libelle, $classe] = statut_libelle($c['statut_exp'] ?? ''); ?>
      <details class="commande-carte">
        <summary>
          <span class="commande-carte__infos">
            <strong>Commande n° <?= e($c['reference']) ?></strong>
            <span><?= date('d/m/Y', strtotime($c['date_commande'])) ?> · <?= (int) $c['nb'] ?> article<?= $c['nb'] > 1 ? 's' : '' ?></span>
          </span>
          <span class="statut <?= $classe ?>"><?= $libelle ?></span>
          <span class="commande-carte__prix"><?= prix($c['total_ttc']) ?></span>
          <span class="btn btn--outline btn--small">Suivre</span>
        </summary>
        <ul class="commande-carte__lignes">
          <?php foreach ($lignesParCommande[$c['id']] ?? [] as $l): ?>
            <li><?= e($l['nom_produit']) ?> × <?= (int) $l['quantite'] ?></li>
          <?php endforeach; ?>
        </ul>
      </details>
    <?php endforeach; ?>

  <?php else: ?>
    <h2>Informations du compte</h2>
    <div class="carte-blanche">
      <form method="post" class="formulaire" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="infos">
        <div class="formulaire__grille">
          <?php champ('prenom', 'Prénom', $client['prenom'], $erreurs, 'text', 'given-name'); ?>
          <?php champ('nom', 'Nom', $client['nom'], $erreurs, 'text', 'family-name'); ?>
          <label class="champ champ--large">Adresse e-mail<input type="email" value="<?= e($client['email']) ?>" disabled></label>
          <?php champ('telephone', 'Téléphone', $client['telephone'] ?? '', $erreurs, 'tel', 'tel', 'champ--large'); ?>
          <?php champ('rue_livraison', 'Adresse de livraison', $client['rue_livraison'] ?? '', $erreurs, 'text', 'street-address', 'champ--large'); ?>
          <?php champ('code_postal_livraison', 'Code postal', $client['code_postal_livraison'] ?? '', $erreurs, 'text', 'postal-code'); ?>
          <?php champ('ville_livraison', 'Ville', $client['ville_livraison'] ?? '', $erreurs, 'text', 'address-level2'); ?>
        </div>
        <label class="case"><input type="checkbox" name="accepte_pub" value="1" <?= $client['accepte_pub'] ? 'checked' : '' ?>> Recevoir la newsletter Oxygène</label>
        <button type="submit" class="btn">Enregistrer les modifications</button>
      </form>
    </div>
        <div class="carte-blanche">
      <form method="post" class="formulaire">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="mdp">
        <h3>Changer de mot de passe</h3>
        <div class="formulaire__grille">
          <?php champ('mdp_actuel', 'Mot de passe actuel', '', $erreurs, 'password', 'current-password'); ?>
          <?php champ('nouveau_mdp', 'Nouveau mot de passe (8 caractères min.)', '', $erreurs, 'password', 'new-password'); ?>
        </div>
        <button type="submit" class="btn btn--dark">Changer le mot de passe</button>
      </form>
    </div>
  <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
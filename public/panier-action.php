<?php
require __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/panier.php');
csrf_check();

$action = $_POST['action'] ?? '';
$retour = $_POST['retour'] ?? '/panier.php';
if (!str_starts_with($retour, '/') || str_starts_with($retour, '//')) $retour = '/panier.php';
$_SESSION['panier'] ??= [];

if ($action === 'ajouter') {
    $idVariante = (int) ($_POST['id_variante'] ?? 0);

    // Depuis la page produit : on retrouve la variante à partir de la couleur et de la taille
    if (!$idVariante && !empty($_POST['id_produit'])) {
        $s = db()->prepare('SELECT id FROM variantes WHERE id_produit = ? AND couleur = ? AND taille = ?');
        $s->execute([(int) $_POST['id_produit'], $_POST['couleur'] ?? '', $_POST['taille'] ?? '']);
        $idVariante = (int) $s->fetchColumn();
    }

    $s = db()->prepare('SELECT v.quantite_stock, p.nom FROM variantes v JOIN produits p ON p.id = v.id_produit WHERE v.id = ?');
    $s->execute([$idVariante]);
    $v = $s->fetch();

    if (!$v || $v['quantite_stock'] < 1) {
        flash("Cette combinaison couleur / taille n'est pas disponible.");
        redirect($retour);
    }

    $qte = max(1, min(9, (int) ($_POST['quantite'] ?? 1)));
    $_SESSION['panier'][$idVariante] = min(($_SESSION['panier'][$idVariante] ?? 0) + $qte, (int) $v['quantite_stock']);
    flash($v['nom'] . ' a été ajouté au panier.');
    redirect($retour);
}

if ($action === 'modifier') {
    $id = (int) ($_POST['id_variante'] ?? 0);
    $qte = (int) ($_POST['quantite'] ?? 0);
    if ($qte <= 0) {
        unset($_SESSION['panier'][$id]);
    } elseif (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] = min($qte, 9);
    }
    redirect('/panier.php');
}

if ($action === 'supprimer') {
    unset($_SESSION['panier'][(int) ($_POST['id_variante'] ?? 0)]);
    redirect('/panier.php');
}

redirect('/panier.php');
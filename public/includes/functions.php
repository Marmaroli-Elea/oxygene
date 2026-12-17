<?php
// Raccourci pour afficher du texte en toute sécurité (protège contre le XSS)
function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

// Affiche un prix au format français : 149.00 -> "149,00 €"
function prix(float $montant): string {
    return number_format($montant, 2, ',', ' ') . ' €';
}

// Récupère les produits depuis la base de données, avec des filtres optionnels
function get_produits(array $filtres = [], ?int $limite = null): array {
    $sql = "
        SELECT p.id, p.nom, p.slug, p.description, p.est_nouveau,
               sc.nom AS sous_categorie, sc.slug AS sous_slug, c.slug AS categorie_slug,
               MIN(ROUND(v.prix_ht * (1 + v.taux_tva / 100), 2)) AS prix_ttc,
               MIN(v.id) AS id_variante,
               (SELECT i.emplacement FROM images_produits i
                JOIN variantes v2 ON v2.id = i.id_variante
                WHERE v2.id_produit = p.id ORDER BY i.ordre LIMIT 1) AS image
        FROM produits p
        JOIN sous_categories sc ON sc.id = p.id_sous_categorie
        JOIN categories c ON c.id = sc.id_categorie
        JOIN variantes v ON v.id_produit = p.id
        WHERE p.statut = 'en_ligne'
    ";
    $params = [];
    if (!empty($filtres['categorie'])) { $sql .= " AND c.slug = :categorie"; $params['categorie'] = $filtres['categorie']; }
    if (!empty($filtres['sous']))      { $sql .= " AND sc.slug = :sous";      $params['sous'] = $filtres['sous']; }
    if (!empty($filtres['exclure']))   { $sql .= " AND p.id <> :exclure";    $params['exclure'] = $filtres['exclure']; }
    $sql .= " GROUP BY p.id ORDER BY p.est_nouveau DESC, p.date_creation DESC";
    if ($limite) { $sql .= " LIMIT " . (int) $limite; }

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/* ---------- Sécurité des formulaires (CSRF) ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Requête invalide.');
    }
}

/* ---------- Outils ---------- */
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}
// flash('texte') enregistre un message ; flash() le lit une fois puis l'efface
function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}
function couleur_hex(string $nom): string {
    $c = ['Kaki' => '#6B7330', 'Terre' => '#8A5A44', 'Sable' => '#AA8A66', 'Bleu brume' => '#C9DBF2',
          'Anthracite' => '#3A3A3A', 'Brun' => '#40271E', 'Noir' => '#1E1E1E'];
    return $c[$nom] ?? '#AA8A66';
}

/* ---------- Catalogue ---------- */
function get_categorie(string $slug): ?array {
    $s = db()->prepare('SELECT * FROM categories WHERE slug = ?');
    $s->execute([$slug]);
    return $s->fetch() ?: null;
}
function get_sous_categories(int $idCategorie): array {
    $s = db()->prepare('SELECT nom, slug FROM sous_categories WHERE id_categorie = ? ORDER BY id');
    $s->execute([$idCategorie]);
    return $s->fetchAll();
}
function get_produit(string $slug): ?array {
    $s = db()->prepare("
        SELECT p.*, sc.nom AS sous_categorie, c.nom AS categorie, c.slug AS categorie_slug
        FROM produits p
        JOIN sous_categories sc ON sc.id = p.id_sous_categorie
        JOIN categories c ON c.id = sc.id_categorie
        WHERE p.slug = ? AND p.statut = 'en_ligne'
    ");
    $s->execute([$slug]);
    return $s->fetch() ?: null;
}
function get_variantes(int $idProduit): array {
    $s = db()->prepare("
        SELECT id, couleur, taille, quantite_stock,
               ROUND(prix_ht * (1 + taux_tva / 100), 2) AS prix_ttc
        FROM variantes WHERE id_produit = ? ORDER BY id
    ");
    $s->execute([$idProduit]);
    return $s->fetchAll();
}

/* ---------- Panier (en session : [id_variante => quantité]) ---------- */
function panier_lignes(): array {
    $panier = $_SESSION['panier'] ?? [];
    if (!$panier) return [];
    $ids = array_keys($panier);
    $marques = implode(',', array_fill(0, count($ids), '?'));
    $s = db()->prepare("
        SELECT v.id, v.couleur, v.taille, v.prix_ht, v.taux_tva,
               ROUND(v.prix_ht * (1 + v.taux_tva / 100), 2) AS prix_ttc,
               p.id AS id_produit, p.nom, p.slug, sc.nom AS sous_categorie
        FROM variantes v
        JOIN produits p ON p.id = v.id_produit
        JOIN sous_categories sc ON sc.id = p.id_sous_categorie
        WHERE v.id IN ($marques)
    ");
    $s->execute($ids);
    $lignes = [];
    foreach ($s->fetchAll() as $l) {
        $l['quantite'] = $panier[$l['id']];
        $l['total'] = $l['prix_ttc'] * $l['quantite'];
        $lignes[] = $l;
    }
    return $lignes;
}
function panier_total(array $lignes): float {
    return array_sum(array_column($lignes, 'total'));
}

/* ---------- Commande ---------- */
function modes_livraison(): array {
    return [
        'domicile' => ['label' => 'Livraison à domicile', 'delai' => '3 à 5 jours ouvrés', 'prix' => 6.90],
        'relais'   => ['label' => 'Point relais',          'delai' => '3 à 5 jours ouvrés', 'prix' => 3.90],
        'boutique' => ['label' => 'Retrait en boutique',   'delai' => 'Sous 48 h',          'prix' => 0],
    ];
}
function frais_livraison(float $sousTotal, string $mode): float {
    if ($sousTotal >= 200) return 0;            // livraison offerte dès 200 €
    return modes_livraison()[$mode]['prix'] ?? 0;
}

function creer_commande(array $lignes, array $infos, array $paiement): string {
    $pdo = db();
    $modes = modes_livraison();
    $sousTotal = panier_total($lignes);
    $frais = frais_livraison($sousTotal, $infos['mode']);
    $totalTtc = $sousTotal + $frais;
    $totalHt = $frais / 1.2;
    foreach ($lignes as $l) { $totalHt += $l['prix_ht'] * $l['quantite']; }
    $totalHt = round($totalHt, 2);

    $pdo->beginTransaction();
    try {
        $s = $pdo->prepare("INSERT INTO commandes
            (reference, id_client, statut, total_ht, total_tva, total_ttc, frais_livraison, mode_livraison,
             prenom_livraison, nom_livraison, email, telephone, rue_livraison, code_postal_livraison, ville_livraison)
            VALUES (?, ?, 'payee', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $s->execute(['TMP-' . bin2hex(random_bytes(6)), $_SESSION['client_id'] ?? null,
            $totalHt, $totalTtc - $totalHt, $totalTtc, $frais, $modes[$infos['mode']]['label'],
            $infos['prenom'], $infos['nom'], $infos['email'], $infos['telephone'] ?: null,
            $infos['rue'], $infos['code_postal'], $infos['ville']]);
        $id = (int) $pdo->lastInsertId();
        $reference = sprintf('OXY-%s-%05d', date('Y'), $id);
        $pdo->prepare('UPDATE commandes SET reference = ? WHERE id = ?')->execute([$reference, $id]);

        $ligne = $pdo->prepare('INSERT INTO lignes_commande (id_commande, id_variante, nom_produit, quantite, prix_unitaire_ht, taux_tva) VALUES (?, ?, ?, ?, ?, ?)');
        $stock = $pdo->prepare('UPDATE variantes SET quantite_stock = quantite_stock - ? WHERE id = ? AND quantite_stock >= ?');
        foreach ($lignes as $l) {
            $nom = $l['nom'] . ' — ' . $l['couleur'] . ($l['taille'] !== 'Unique' ? ' / ' . $l['taille'] : '');
            $ligne->execute([$id, $l['id'], $nom, $l['quantite'], $l['prix_ht'], $l['taux_tva']]);
            $stock->execute([$l['quantite'], $l['id'], $l['quantite']]);
            if ($stock->rowCount() === 0) {
                throw new RuntimeException('Stock insuffisant pour ' . $l['nom'] . '.');
            }
        }

        $pdo->prepare("INSERT INTO paiements (id_commande, prestataire, montant, statut, derniers_chiffres, reference_prestataire)
                       VALUES (?, 'simulation', ?, 'accepte', ?, ?)")
            ->execute([$id, $totalTtc, $paiement['derniers_chiffres'], 'SIM-' . bin2hex(random_bytes(6))]);
        $pdo->prepare('INSERT INTO expeditions (id_commande, transporteur) VALUES (?, ?)')
            ->execute([$id, $modes[$infos['mode']]['label']]);

        $pdo->commit();
        return $reference;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}


/* ---------- Compte client ---------- */
function client_connecte(): ?array {
    if (empty($_SESSION['client_id'])) return null;
    static $client = null;
    if ($client === null) {
        $s = db()->prepare('SELECT * FROM clients WHERE id = ?');
        $s->execute([$_SESSION['client_id']]);
        $client = $s->fetch() ?: null;
    }
    return $client;
}

function statut_libelle(string $statut): array {
    return [
        'en_preparation' => ['En préparation', 'statut--brume'],
        'expediee'       => ['Expédiée', 'statut--sable'],
        'livree'         => ['Livrée', 'statut--vert'],
    ][$statut] ?? ['En préparation', 'statut--brume'];
}


/* ---------- Affichage d'un champ de formulaire avec son erreur ---------- */
function champ(string $nom, string $label, string $valeur, array $erreurs, string $type = 'text', string $autocomplete = 'off', string $classe = ''): void { ?>
  <label class="champ <?= $classe ?> <?= isset($erreurs[$nom]) ? 'champ--erreur' : '' ?>">
    <?= e($label) ?>
    <input type="<?= $type ?>" name="<?= $nom ?>" value="<?= e($valeur) ?>" autocomplete="<?= $autocomplete ?>" <?= isset($erreurs[$nom]) ? 'aria-invalid="true"' : '' ?>>
    <?php if (isset($erreurs[$nom])): ?><span class="erreur" role="alert"><?= e($erreurs[$nom]) ?></span><?php endif; ?>
  </label>
<?php }


// Images d'un produit (pour une couleur, ou toutes), en ne gardant que les fichiers présents
function get_images(int $idProduit, ?string $couleur = null): array
{
    $sql = 'SELECT DISTINCT i.emplacement, i.texte_alt, i.ordre, v.couleur
            FROM images_produits i
            JOIN variantes v ON v.id = i.id_variante
            WHERE v.id_produit = ?' . ($couleur !== null ? ' AND v.couleur = ?' : '') . '
            ORDER BY i.ordre, v.id';
    $req = db()->prepare($sql);
    $req->execute($couleur !== null ? [$idProduit, $couleur] : [$idProduit]);

    return array_values(array_filter(
        $req->fetchAll(),
        fn($img) => is_file($_SERVER['DOCUMENT_ROOT'] . $img['emplacement'])
    ));
}

// Photo principale pour les cartes : la vue de face de la première couleur disponible
function image_principale(int $idProduit): ?array
{
    return get_images($idProduit)[0] ?? null;
}
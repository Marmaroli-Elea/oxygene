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
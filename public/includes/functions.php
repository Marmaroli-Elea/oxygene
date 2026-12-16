<?php
// Raccourci pour afficher du texte en toute sécurité (protège contre le XSS)
function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

// Affiche un prix au format français : 149.00 -> "149,00 €"
function prix(float $montant): string {
    return number_format($montant, 2, ',', ' ') . ' €';
}
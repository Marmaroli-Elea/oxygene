<?php
require __DIR__ . '/includes/init.php';

echo '<pre>';
echo 'Base utilisée par le site : ' . db()->query('SELECT DATABASE()')->fetchColumn() . "\n\n";

echo "Clients :\n";
foreach (db()->query('SELECT id, email, LENGTH(mot_de_passe_hash) AS longueur_hash FROM clients') as $c) {
    print_r($c);
}

echo "\nStructure de la colonne mot de passe :\n";
print_r(db()->query("SHOW COLUMNS FROM clients LIKE 'mot_de_passe_hash'")->fetch());
echo '</pre>';
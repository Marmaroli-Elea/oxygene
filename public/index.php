<?php
try {
    $pdo = new PDO(
        'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
        getenv('DB_USER'),
        getenv('DB_PASSWORD')
    );
    $db = 'Base de données connectée ✔';
} catch (PDOException $e) {
    $db = 'Erreur de connexion : ' . htmlspecialchars($e->getMessage());
}
?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><title>Oxygène</title></head>
<body>
  <h1>Bonjour Oxygène</h1>
  <p><?= $db ?></p>
  <p>PHP <?= PHP_VERSION ?></p>
</body>
</html>
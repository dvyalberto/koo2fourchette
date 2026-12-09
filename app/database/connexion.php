<?php

require_once __DIR__ . '/../../config.php';

try {

    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS
    );

} catch (PDOException $e) {

    die('Erreur de connexion à la base de données.');

}

return $pdo;
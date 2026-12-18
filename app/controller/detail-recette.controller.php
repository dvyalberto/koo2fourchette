<?php

require_once __DIR__ . '/../database/connexion.php';
require_once __DIR__ . '/../model/recette.model.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int) $_GET['id'] <= 0) {
    http_response_code(400);
    die('Erreur 400 : identifiant inconnu mon gars ');
}

$recette = getRecetteById($pdo, (int) $_GET['id']);

if (!$recette) {
    http_response_code(404);
    die('Erreur 404 : Désolé, la recette demandée n\'existe pas mon pote ');
} 
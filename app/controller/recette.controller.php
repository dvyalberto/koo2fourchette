<?php

require_once __DIR__ . '/../database/connexion.php';
require_once __DIR__ . '/../model/recette.model.php';

$recettes = getRecettes($pdo);
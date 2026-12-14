<?php


function getRecettes(PDO $pdo): array
{
    $sql = "SELECT idRecette, titre, difficulte, prix
            FROM recettes
            ORDER BY titre ASC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}
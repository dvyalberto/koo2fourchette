<?php


function getRecettes(PDO $pdo): array
{
    $sql = "SELECT idRecette, titre, difficulte, prix, image
            FROM recettes
            ORDER BY titre ASC";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}
function getRecetteById(PDO $pdo, int $id): array|false
{
    $sql = "SELECT recettes.*, categories.nomCategorie
            FROM recettes
            INNER JOIN categories
            ON recettes.categorie = categories.idCategorie
            WHERE recettes.idRecette = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch();
}
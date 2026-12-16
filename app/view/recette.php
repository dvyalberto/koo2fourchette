<?php if (empty($recettes)) : ?>

    <p>Aucune recette disponible pour le moment.</p>

<?php else : ?>

    <?php foreach ($recettes as $recette) : ?>

        <?php require __DIR__ . '/common/carte-recette.php'; ?>

    <?php endforeach; ?>

<?php endif; ?>

<?php if (empty($recettes)) : ?>

    <p>Aucune recette disponible pour le moment.</p>

<?php else : ?>

    <?php foreach ($recettes as $recette) : ?>

        <article>
            <h2><?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?></h2>

            <p>Difficulté : <?= htmlspecialchars($recette['difficulte'], ENT_QUOTES, 'UTF-8') ?></p>

            <p>Prix : <?= htmlspecialchars($recette['prix'], ENT_QUOTES, 'UTF-8') ?> €</p>
        </article>

    <?php endforeach; ?>

<?php endif; ?>
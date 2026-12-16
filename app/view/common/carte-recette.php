<article class="carte-recette-dynamique">
    <img
        class="image-recette"
    src="/koo2fourchette/img/<?= htmlspecialchars($recette['image'], ENT_QUOTES, 'UTF-8') ?>"
        alt="<?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="infos-recette">

        <h3><?= htmlspecialchars($recette['titre'], ENT_QUOTES, 'UTF-8') ?></h3>

        <p>Difficulté : <?= htmlspecialchars($recette['difficulte'], ENT_QUOTES, 'UTF-8') ?></p>

        <p>Prix : <?= htmlspecialchars($recette['prix'], ENT_QUOTES, 'UTF-8') ?> €</p>

    </div>

</article>
<a href="index.php?page=recette&id=<?= $recette['idRecette'] ?>">

    <article class="carte-recette-dynamique">

        <img
            class="image-recette"
            src="/koo2fourchette/img/<?= htmlspecialchars($recette['image']) ?>"
            alt="<?= htmlspecialchars($recette['titre']) ?>"
        >

        <div class="infos-recette">

            <h3><?= htmlspecialchars($recette['titre']) ?></h3>

            <p>Difficulté : <?= htmlspecialchars($recette['difficulte']) ?></p>

            <p>Prix : <?= htmlspecialchars($recette['prix']) ?> €</p>

        </div>

    </article>

</a>
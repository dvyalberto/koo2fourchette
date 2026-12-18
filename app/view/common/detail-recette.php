<h1><?= htmlspecialchars($recette['titre']) ?></h1>

<p><?= htmlspecialchars($recette['chapo'] ?? '') ?></p>

<p>Catégorie : <?= htmlspecialchars($recette['nomCategorie']) ?></p>

<p>Durée : <?= htmlspecialchars($recette['duree'] ?? '') ?> minutes</p>

<p>Difficulté : <?= htmlspecialchars($recette['difficulte']) ?></p>

<p>Prix : <?= htmlspecialchars($recette['prix']) ?> €</p>

<h2>Ingrédients</h2>
<p><?= htmlspecialchars($recette['ingredients']) ?></p>

<h2>Préparation</h2>
<p><?= htmlspecialchars($recette['preparation']) ?></p>
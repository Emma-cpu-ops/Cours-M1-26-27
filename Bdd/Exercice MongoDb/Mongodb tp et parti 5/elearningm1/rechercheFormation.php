<?php

require 'connexion.php';

$filtre = [];

if (!empty($_GET["titre"])) {
    $filtre["titre"] = new MongoDB\BSON\Regex($_GET["titre"], "i");
}

if (!empty($_GET["categorie"])) {
    $filtre["categorie"] = $_GET["categorie"];
}

if (!empty($_GET["niveau"])) {
    $filtre["niveau"] = $_GET["niveau"];
}

if (!empty($_GET["prixMax"])) {
    $filtre["prix"] = [
        '$lte' => (int) $_GET["prixMax"]
    ];
}

$resultats = $formations->find($filtre);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche formation</title>
</head>
<body>

<h1>Recherche de formations</h1>

<form method="GET">

    <label>Titre :</label>
    <input type="text" name="titre">

    <label>Catégorie :</label>
    <input type="text" name="categorie">

    <label>Niveau :</label>
    <input type="text" name="niveau">

    <label>Prix maximum :</label>
    <input type="number" name="prixMax">

    <button type="submit">Rechercher</button>

</form>

<h2>Résultats</h2>

<?php foreach ($resultats as $formation): ?>

    <div>
        <h3><?= $formation['titre'] ?></h3>
        <p>Catégorie : <?= $formation['categorie'] ?></p>
        <p>Niveau : <?= $formation['niveau'] ?></p>
        <p>Prix : <?= $formation['prix'] ?> €</p>
    </div>

<?php endforeach; ?>

</body>
</html>
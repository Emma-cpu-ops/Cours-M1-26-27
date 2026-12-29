<?php

require 'connexion.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $etudiant = [
        "_id" => (int) $_POST["id"],
        "nom" => $_POST["nom"],
        "prenom" => $_POST["prenom"],
        "email" => $_POST["email"],
        "age" => (int) $_POST["age"],
        "niveau" => $_POST["niveau"]
    ];

    $etudiants->insertOne($etudiant);

    $message = "Étudiant ajouté avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un étudiant</title>
</head>
<body>

<h1>Ajouter un étudiant</h1>

<p><?= $message ?></p>

<form method="POST">

    <label>ID :</label>
    <input type="number" name="id" required>
    <br><br>

    <label>Nom :</label>
    <input type="text" name="nom" required>
    <br><br>

    <label>Prénom :</label>
    <input type="text" name="prenom" required>
    <br><br>

    <label>Email :</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Age :</label>
    <input type="number" name="age" required>
    <br><br>

    <label>Niveau :</label>
    <input type="text" name="niveau" required>
    <br><br>

    <button type="submit">Ajouter</button>

</form>

</body>
</html>
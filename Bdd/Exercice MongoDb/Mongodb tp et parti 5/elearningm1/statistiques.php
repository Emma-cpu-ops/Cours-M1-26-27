<?php

require 'connexion.php';

$stats = $inscriptions->aggregate([
    [
        '$group' => [
            '_id' => '$formationId',
            'nombre' => ['$sum' => 1]
        ]
    ],
    [
        '$sort' => [
            'nombre' => -1
        ]
    ]
]);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques</title>
</head>
<body>

<h1>Statistiques</h1>

<h2>Nombre d'inscriptions par formation</h2>

<table border="1">

    <tr>
        <th>Formation ID</th>
        <th>Formation Titre</th>
        <th>Nombre d'inscriptions</th>
    </tr>

    <?php foreach ($stats as $stat): ?>

        <tr>
            <td><?= $stat['_id'] ?></td>
            <td><?= $stat['nombre'] ?></td>
        </tr>

    <?php endforeach; ?>

</table>

</body>
</html>
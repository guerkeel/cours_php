<?php
    $manga = [
        [ "titre" => "A silent voice", "auteur" => "Yoshitoki Oima", "annee" => 2013, "genre" => "drame" ],
        [ "titre" => "One piece", "auteur" => "Eiichiro Oda", "annee" => 1997, "genre" => "aventure" ],
        [ "titre" => "Death note", "auteur" => "Tsugumi Ohba", "annee" => 2003, "genre" => "thriller" ]
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Mangas</h1>
    <ul>
        <?php foreach ($manga as $m) { ?>
            <li>
                <h2><?= $m["titre"] ?></h2>
                <p>Auteur : <?= $m["auteur"] ?></p>
                <p>Année : <?= $m["annee"] ?></p>
                <p>Genre : <?= $m["genre"] ?></p>
            </li>
        <?php } ?>
    </ul>
</body>
</html>
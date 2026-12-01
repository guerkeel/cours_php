<?php
    function surface(int $longueur, int $largeur):int {
        return $longueur*$largeur;
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 6</title>
</head>
<body>
    <p>Surface d'une chambre de longueur et largeur 3m : <?= surface(3, 3) ?> m²</p>
    <p>Surface d'un salon de longueur 5m et de largeur 4m : <?= surface(5, 4) ?> m²</p>
</body>
</html>
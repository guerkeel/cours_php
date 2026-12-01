<?php
    $username ="guerkeel";
    $score = 50;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 3</title>
</head>
<body>
    <p>
        <?php
            if ($score < 100) {
                echo "il faut au moins 100 points pour acceder au niveau bonus.";
            } else {
                echo "Bienvenue dans le niveau bonus, $username !";
            }
        ?>
    </p>
</body>
</html>
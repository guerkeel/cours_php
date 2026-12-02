<?php
    // http://localhost/cours_php/exercice9.php?prenom=Alan
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 9</title>
</head>
<body>
    <?php 
        if (isset($_GET["prenom"])) {
            echo "joyeux anniverssaire ".htmlspecialchars($_GET["prenom"]);
        } else {
            echo "le paramètre nom n'est pas présent dans l'url";
        }
    ?>
</body>
</html>
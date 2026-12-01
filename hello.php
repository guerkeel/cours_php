<?php
    echo "hello, world";
    $prenom = "Assen";
    $age = 15;
?>

<h1>Mon prenom est : <?= $prenom ?></h1>

<?php 
    if ($age >=18) {
        echo "Tu peux faire un peu de gameplay";
    } else {
        echo "VA TE FAIRE FOUTRE T'AS QUE $age ANS";
    }
?>
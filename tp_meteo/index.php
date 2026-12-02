<?php
    $meteo = [
        ["name" => "Paris", "weather" => "nuageux", "min_temp" => 5, "max_temp" => 15],
        ["name" => "Amsterdam", "weather" => "nuageux", "min_temp" => 5, "max_temp" => 15],
        ["name" => "Nice", "weather" => "ensoleillé", "min_temp" => 5, "max_temp" => 15],
        ["name" => "Montréal", "weather" => "ensoleillé", "min_temp" => 5, "max_temp" => 15],
        ["name" => "Port-Au-Prince", "weather" => "pluvieux", "min_temp" => 5, "max_temp" => 15],
        ["name" => "Washington", "weather" => "pluvieux", "min_temp" => 5, "max_temp" => 15]
    ]
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>TP meteo</h1>
    <form action="" method="post">
        <label for="ville">Choisir une ville:</label>
        <select name="ville" id="ville">
            <?php foreach ($meteo as $index=>$m): ?>
                <option value="<?= $index ?>"><?= $m["name"] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["ville"])): ?> 
        <section>
            <?php 
            $indexville = $_POST["ville"];
            $V = $meteo[$indexville];
            ?>

        <h2><?= $V["name"] ?></h2>
        <h3>Temps : <?= $V["weather"] ?></h3>
        <p>Temp min : <?= $V["min_temp"]; ?>° / max <?= $V["max_temp"] ?>°</p>
    <?php endif; ?>
</body>
</html>
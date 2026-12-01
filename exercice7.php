<?php
    function getPriceWithVAT(float $price, float $vat):float{
        return $price + ($price*$vat/100);
    }
    $priceWithTax = 1000
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p> PC Portable Dell: <?= $priceWithTax ?> euros HT <?= getPriceWithVAT($priceWithTax, 20) ?> euros TTC</p>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Exemple Post</h1>
    <form action="" method="post">
        <p>
            <label for="last_name">Nom</label>
            <input type="text" name="last_name" id="last_name">
            <label for="first_name">Prénom</label>
            <input type="text" name="first_name" id="first_name">
            
        </p>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["last_name"]) && isset($_POST["first_name"])): ?> 
        <section>
            <p>Nom: <?= htmlspecialchars($_POST["last_name"]) ?></p>
            <p>Prénom: <?= htmlspecialchars($_POST["first_name"]) ?></p>
        </section>
    <?php endif; ?>
</body>
</html>
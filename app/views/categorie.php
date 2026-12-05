<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test</title>
</head>
<body>
    <?php foreach ($liste as $categorie): ?>
        <p><?php echo $categorie['libelle']; ?></p>
    <?php endforeach; ?>
    <?= $user['nom'] ?> <?= $user['prenom'] ?>
    <a href="/logout">Se deconnecter</a>
</body>
</html>
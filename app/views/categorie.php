<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories</title>
    <link rel="stylesheet" href="/css/topbar.css">
</head>
<body>
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <?php foreach ($liste as $categorie): ?>
        <p><?php echo $categorie['libelle']; ?></p>
    <?php endforeach; ?>
</body>
</html>
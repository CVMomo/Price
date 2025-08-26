<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Comparateur de Prix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🛒 Comparateur de Prix</h1>
    <form action="comparer.php" method="GET">
        <input type="text" name="produit" placeholder="Rechercher un produit..." required>
        <button type="submit">Comparer</button>
    </form>
    <p><a href="ajouter.php">➕ Ajouter un produit et un prix</a></p>
</body>
</html>

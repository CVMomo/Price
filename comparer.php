<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats de comparaison</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Résultats de comparaison</h1>
    <?php
    if (isset($_GET['produit'])) {
        $produit = $_GET['produit'];

        // Chercher le produit
        $sql = "SELECT p.id, p.nom FROM produits p WHERE p.nom LIKE '%$produit%'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($prod = $result->fetch_assoc()) {
                echo "<h2>Produit : " . $prod['nom'] . "</h2>";

                $idProduit = $prod['id'];
                $sqlPrix = "SELECT v.nom AS vendeur, v.ville, pr.prix 
                            FROM prix pr
                            JOIN vendeurs v ON pr.vendeur_id = v.id
                            WHERE pr.produit_id = $idProduit
                            ORDER BY pr.prix ASC";
                $resPrix = $conn->query($sqlPrix);

                if ($resPrix->num_rows > 0) {
                    echo "<table border='1'>
                            <tr><th>Vendeur</th><th>Ville</th><th>Prix</th></tr>";
                    while ($row = $resPrix->fetch_assoc()) {
                        echo "<tr><td>" . $row['vendeur'] . "</td><td>" . $row['ville'] . "</td><td>" . $row['prix'] . " F CFA</td></tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>Aucun prix disponible pour ce produit.</p>";
                }
            }
        } else {
            echo "<p>Produit non trouvé.</p>";
        }
    }
    ?>
    <p><a href="index.php">🔙 Retour</a></p>
</body>
</html>

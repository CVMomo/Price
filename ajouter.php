<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>➕ Ajouter un produit et son prix</h1>
    <form method="POST">
        <input type="text" name="produit" placeholder="Nom du produit" required><br>
        <input type="text" name="categorie" placeholder="Catégorie (ex: Téléphonie)" required><br>
        <input type="text" name="vendeur" placeholder="Nom du vendeur" required><br>
        <input type="text" name="ville" placeholder="Ville du vendeur" required><br>
        <input type="number" name="prix" placeholder="Prix en F CFA" required><br>
        <button type="submit" name="ajouter">Ajouter</button>
    </form>

    <?php
    if (isset($_POST['ajouter'])) {
        $produit = $_POST['produit'];
        $categorie = $_POST['categorie'];
        $vendeur = $_POST['vendeur'];
        $ville = $_POST['ville'];
        $prix = $_POST['prix'];

        // Vérifier si produit existe
        $sqlProd = "INSERT INTO produits (nom, categorie) VALUES ('$produit','$categorie')";
        $conn->query($sqlProd);
        $idProduit = $conn->insert_id;

        // Ajouter vendeur
        $sqlVend = "INSERT INTO vendeurs (nom, ville) VALUES ('$vendeur','$ville')";
        $conn->query($sqlVend);
        $idVendeur = $conn->insert_id;

        // Ajouter prix
        $sqlPrix = "INSERT INTO prix (produit_id, vendeur_id, prix) VALUES ($idProduit, $idVendeur, $prix)";
        if ($conn->query($sqlPrix)) {
            echo "<p>✅ Produit et prix ajoutés avec succès !</p>";
        }
    }
    ?>
    <p><a href="index.php">🔙 Retour</a></p>
</body>
</html>

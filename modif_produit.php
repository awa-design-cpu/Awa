<?php
require_once("ajout_produit.php");

if(isset($_GET["id"])) {
    $id = $_GET["id"];
    $pdo = new PDO( "mysql:host=localhost;dbname=projet;charset=utf8", "root", "");
    $sql = "SELECT * FROM produits WHERE id = ?";
    $stm = $pdo->prepare($sql);
    $stm->execute([$id]);
    $produits= $stm->fetch(PDO::FETCH_ASSOC); 
}
?>

<form action="database.php" method="post">
    <label for="name">Nom :</label>
    <input type="text" value="<?php echo $produits['name']; ?>" name="name"><br><br>
    <label for="libelle">Libellé :</label>
    <input type="text" value="<?php echo $produits['libelle']; ?>" name="libelle"><br><br>
    <label for="prix">Prix :</label>
    <input type="text" value="<?php echo $produits['prix']; ?>" name="prix"><br><br>
    <label for="quantite">Quantité :</label>
    <input type="text" value="<?php echo $produits['quantite']; ?>" name="quantite"><br><br>
    <button type="submit" name="modifier">Modifier</button>
</form>
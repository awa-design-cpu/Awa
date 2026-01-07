<?php
require_once("ajout_categorie.php");

if(isset($_GET["id"])) {
    $id = $_GET["id"];
    $pdo = new PDO( "mysql:host=localhost;dbname=projet;charset=utf8", "root", "");
    $sql = "SELECT * FROM categories WHERE id = ?";
    $stm = $pdo->prepare($sql);
    $stm->execute([$id]);
    $categories = $stm->fetch(PDO::FETCH_ASSOC); 
}
?>

<form action="database.php" method="post">
    <label for="id">ID :</label>
    <input type="text" value="<?php echo $categories['id']; ?>" name="id" readonly><br><br>
    <label for="name">NAME :</label>
    <input type="text" value="<?php echo $categories['name']; ?>" name="name"><br><br>
    <label for="description">DESCRIPTION :</label>
    <input type="text" value="<?php echo $categories['description']; ?>" name="description"><br><br>
    <button type="submit" name="modifier">Modifier</button>
</form>
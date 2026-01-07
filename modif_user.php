<?php
require_once("ajout_user.php");

if(isset($_GET["id"])) {
    $id = $_GET["id"];
    $pdo = new PDO( "mysql:host=localhost;dbname=projet;charset=utf8", "root", "");
    $sql = "SELECT * FROM utilisateurs WHERE id = ?";
    $stm = $pdo->prepare($sql);
    $stm->execute([$id]);
    $utilisateurs= $stm->fetch(PDO::FETCH_ASSOC); 
}
?>

<form action="database.php" method="post">
    <label for="id">id :</label>
    <input type="text" value="<?php echo $utilisateurs['id']; ?>" name="id" readonly><br><br>
    <label for="nom">username :</label>
    <input type="text" value="<?php echo $utilisateurs['username']; ?>" name="nom"><br><br>
    <label for="libelle">email :</label>
    <input type="text" value="<?php echo $utilisateurs['email']; ?>" name="libelle"><br><br>
    <label for="prix">password :</label>
    <input type="text" value="<?php echo $utilisateurs['password']; ?>" name="prix"><br><br>
    <label for="quantite">role :</label>
    <input type="text" value="<?php echo $utilisateurs['role']; ?>" name="quantite"><br><br>
    <button type="submit" name="modifier">Modifier</button>
</form>
<?php
require_once("database.php");  
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: liste_categorie.php");
    exit;
}

$id = $_GET['id'];
$pdo = new PDO( "mysql:host=localhost;dbname=projet;charset=utf8", "root", "");
$sql  = "DELETE FROM categories WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

header("Location: liste_categorie.php");
exit;
?>
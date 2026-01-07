<?php
session_start();
require_once "database.php";
if (isset($_POST["ajouter"])) {
    $name= trim($_POST["name"]);
    $description = ($_POST["description"]);
    $libelle = ($_POST["libelle"]);
    $prix = ($_POST["prix"]);
    $quantite = (int)($_POST["quantite"]);
    $category_id = (int)($_POST["category_id"]);
    $pdo = openConnexion();
   if($pdo){
        $sql = "INSERT INTO produits(name,description,libelle,prix,quantite,category_id) VALUES(?,?,?,?,?,?)";
        $stm = $pdo->prepare($sql);
        $stm->execute([$name,$description,$libelle,$prix,$quantite,$category_id]);
        header("location:liste_produit.php");
    }else{
        echo "erreur de connexion";
    }
    }
    if (isset($_GET["ids"])) {
        $id = $_GET["ids"];
        $pdo = openConnexion();
        if($pdo){
            $sql = "DELETE FROM produits WHERE id = ?";
            $stm = $pdo->prepare($sql);
             $stm->execute([$id]);
            header("location:liste_produit.php");
        }
    }
    if (isset($_POST["modifier"])) {
        $name = htmlspecialchars($_POST["name"]);
        $description = htmlspecialchars($_POST["description"]);
        $libelle = htmlspecialchars($_POST["libelle"]);
        $prix = htmlspecialchars($_POST["prix"]);
        $quantite = (int)$_POST["quantite"];
        $category_id = (int)$_POST["category_id"];
        $libelle = htmlspecialchars($_POST["libelle"]);
        $id = $_POST["id"];
        $pdo = openConnexion();
       if($pdo){
            $sql = "UPDATE produits SET name=?, description=?, libelle=?, prix=?, quantite=?, category_id=? WHERE id=?";
            $stm = $pdo->prepare($sql);
            $stm->execute([$name,$description,$libelle,$prix,$quantite,$category_id]);
            header("location:liste_produit.php");
            //echo "connexion reussie";
        }else{
            echo "erreur de connexion";
        }
        }
       
?>

 
<?php
session_start();
require_once "database.php";
if (isset($_POST["ajouter"])) {
    $name= trim($_POST["name"]);
   $description = ($_POST["description"]);
    $pdo = openConnexion();
   if($pdo){
        $sql = "INSERT INTO categories(name,description) VALUES(?,?)";
        $stm = $pdo->prepare($sql);
        $stm->execute([$name,$description]);
        header("location:liste_categorie.php");
        //echo "connexion reussie";
    }else{
        echo "erreur de connexion";
    }
    }
    if (isset($_GET["ids"])) {
        $id = $_GET["ids"];
        $pdo = openConnexion();
        if($pdo){
            $sql = "DELETE FROM categories WHERE id = ?";
            $stm = $pdo->prepare($sql);
             $stm->execute([$id]);
            header("location:liste_categorie.php");
        }
    }
    if (isset($_POST["modifier"])) {
        $name = htmlspecialchars($_POST["name"]);
        $description = htmlspecialchars($_POST["description"]);
        $pdo = openConnexion();
       if($pdo){
            $sql = "UPDATE produits SET name=?, description=? WHERE id=?";
            $stm = $pdo->prepare($sql);
            $stm->execute([$name,$description]);
            header("location:liste_categorie.php");
            //echo "connexion reussie";
        }else{
            echo "erreur de connexion";
        }
        }
       
?>

 
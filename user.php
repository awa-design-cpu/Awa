<?php
session_start();
require_once "database.php";
if (isset($_POST["ajouter"])) {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"] ?? 'standard'; 
 $validRoles = [
    'standard',
    'standard et administrateur',
    'administrateur et standard'
 ];

 if (!in_array($role, $validRoles)) {
    $role = 'standard'; 
 }
    $pdo = openConnexion();
    if ($pdo) {
        $sql = "INSERT INTO utilisateurs( username, email, password, role)
                VALUES (?, ?, ?, ?)";
        $stm = $pdo->prepare($sql);
        $stm->execute([$username, $email, $password, $role]);
        header("location:liste_user.php");
    }
 }
 if (isset($_GET["sup"])) {
    $id = $_GET["sup"];
    $pdo = openConnexion();
    if ($pdo) {
        $sql = "DELETE FROM utilisateurs WHERE id = ?";
        $stm = $pdo->prepare($sql);
        $stm->execute([$id]);
        header("location:liste_user.php");
    }
}
if (isset($_POST["modifier"])) {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];

    $pdo = openConnexion();
    if ($pdo) {
        $sql = "UPDATE utilisateurs
                SET username=?, email=?, password=?, role=?
                WHERE id=?";
        $stm = $pdo->prepare($sql);
        $stm->execute([$username, $email, $password, $role]);
        header("location:liste_user.php");
    }
}


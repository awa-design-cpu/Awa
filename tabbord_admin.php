<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrateur') {
    header("Location: connexion.php");
    exit;
}
$nb_produits = 2;     
$nb_categories = 3;   
$nb_utilisateurs = 4; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
}

.header-bg {
    background-color: #2c3e50;
    text-align: center;
    padding: 25px 0;
    border-bottom: 4px solid #1a252f;
}

.header-bg h2 {
    color: #fff; 
    font-size: 28px;
    margin: 0;
    letter-spacing: 1px;
}

.dashboard-links {
    display: flex;
    justify-content: center; 
    gap: 30px;
    flex-wrap: wrap;
    margin: 40px 0;
}

.link-box {
    width: 200px;
    height: 200px;
    background-color: #fff;
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-decoration: none;
    padding: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    text-align: center;
}

.link-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}

.link-box h3 {
    margin: 0;
    font-size: 22px;
    color: #333;
    margin-bottom: 10px;
}

.link-box p {
    font-size: 18px;
    color: #555;
    margin-bottom: 15px;
}

.main-link {
    display: inline-block;
    padding: 8px 16px;
    background-color: #3498db;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
}

.main-link:hover {
    background-color: #2980b9;
}

.logout-btn {
    display: block;
    width: 200px;
    margin: 40px auto;
    text-align: center;
    padding: 12px 0;
    background-color: #e74c3c;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.logout-btn:hover {
    background-color: #c0392b;
    transform: translateY(-3px);
}

footer {
    text-align: center;
    padding: 15px 0;
    color: #6c757d;
    font-size: 14px;
    border-top: 1px solid #dee2e6;
}
</style>
</head>
<body>

<div class="header-bg">
    <h2>Interface Admin</h2>
</div>

<div class="dashboard-links">
    <div class="link-box">
        <h3>Produit</h3>
        <p><?= $nb_produits ?> produits</p>
        <a href="liste_produit.php" class="main-link">Voir Produit</a>
    </div>
    <div class="link-box">
        <h3>Catégorie</h3>
        <p><?= $nb_categories ?> catégories</p>
        <a href="ajout_categorie.php" class="main-link">Créer</a>
    </div>
    <div class="link-box">
        <h3>Utilisateur</h3>
        <p><?= $nb_utilisateurs ?> utilisateurs</p>
        <a href="liste_user.php" class="main-link">Users</a>
    </div>

</div>
<div class="container my-4">
    <?php include "liste_produit.php"; ?>
</div>
<div class="container my-4">
    <?php include "liste_user.php"; ?>
</div>
<div class ="container my-4">
    <?php include "liste_categorie.php"; ?>

</div>
<a href="" class="logout-btn">Déconnexion</a>

<footer>
    ©️ 2026 Mon Application - Tous droits réservés
</footer>

</body>
</html>
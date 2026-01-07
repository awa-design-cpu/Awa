<?php
require_once("database.php");
$pdo = openConnexion();

$sql = "SELECT * FROM produits"; 
$stm = $pdo->prepare($sql); 
$stm->execute(); 
$produits = $stm->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liste des utilisateurs</title>
<style>
    table {
        width: 90%;
        margin: 30px auto;
        border-collapse: collapse;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        font-size: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    table th {
        padding: 14px;
        text-align: left;
        color: #000000; 
        font-weight: bold;
        background-color: #dcdcdc; 
        border-bottom: 2px solid #999999;
    }

    table td {
        padding: 14px;
        color: #222222; 
    }

    table tr:nth-child(odd) {
        background-color: #f5f5f5;
    }

    table tr:nth-child(even) {
        background-color: #e0e0e0;
    }

    table tr:hover {
        background-color: #cfcfcf;
        transition: 0.2s;
    }

    table a {
        text-decoration: none;
        font-weight: bold;
        padding: 6px 12px;
        border-radius: 6px;
        transition: 0.3s;
        font-size: 14px;
    }

    table a.modify {
        color: #333333; 
    }

    table a.modify:hover {
        background-color: #b0b0b0;
        color: #000;
    }

    table a.delete {
        color: #990000; 
    }

    table a.delete:hover {
        background-color: #ffcccc;
    }

    h2 {
        text-align: center;
        color: #2c3e50;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        margin-top: 30px;
    }

    
    .btn-login {
        display: inline-block;
        background-color: #2c3e50; 
        color: white;
        padding: 12px 25px;
        margin: 20px auto 50px auto;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        font-size: 16px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        background-color: #1a252f;
    }

    .btn-container {
        width: 90%;
        margin: 0 auto;
        text-align: left; 
    }
</style>
</head>
<body>

<h2>Liste des Produits</h2>

<table>
    <tr>
        <th>ID</th>
        <th>NOM</th>
        <th>DESCRIPTION</th>
        <th>PRIX</th>
        <th>Quantité</th>
        <th>Category ID</th>
    </tr>
    <?php foreach($produits as $p): ?>
    <tr>
        <td><?= htmlspecialchars($p["id"]); ?></td>
        <td><?= htmlspecialchars($p["name"]); ?></td>
        <td><?= htmlspecialchars($p["description"]); ?></td>
        <td><?= htmlspecialchars($p["prix"]); ?></td>
        <td><?= htmlspecialchars($p["quantite"]); ?></td>
        <td><?= htmlspecialchars($p["category_id"]); ?></td>
        <td>
            <a href="modif_produit.php?id=<?= $p['id']; ?>" class="modify">Modifier</a>
            <a href="suppression_produit.php?id=<?= $p['id']; ?>" class="delete">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
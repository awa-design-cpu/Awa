<?php
require_once ("database.php");
$pdo= openConnexion();

$sql= "SELECT * FROM categories"; 
$stm= $pdo->prepare($sql); 
$stm->execute(); 
$categories= $stm->fetchAll(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
table {
    width: 85%;
    margin: 40px auto;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 15px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    overflow: hidden;
}
th {
    background-color: #2E3B4E; 
    color: #EAEAEA; 
    padding: 14px 12px;
    text-align: left;
    letter-spacing: 0.5px;
}
td {
    padding: 12px 10px;
    color: #3A3A3A; 
    border-bottom: 1px solid #ddd;
}
tr:nth-child(even) {
    background-color: #F7F9FC; 
}

tr:hover {
    background-color: #E3EDF7; 
}
a {
    text-decoration: none;
    padding: 6px 14px;
    border-radius: 5px;
    font-weight: 500;
    margin-right: 6px;
    transition: all 0.2s ease-in-out;
    font-size: 14px;
}
a.modifier {
    background-color: #5DADE2; 
    color: white;
}

a.modifier:hover {
    background-color: #3498DB; 
}
a.supprimer {
    background-color: #EC7063; 
    color: white;
}

a.supprimer:hover {
    background-color: #E74C3C; 
}
h2 {
    text-align: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #2E3B4E; 
    margin-top: 30px;
    margin-bottom: 20px;
    font-size: 26px;
    letter-spacing: 1px;
}
</style>
</head>
<body>
    <h2>Liste des Catégories</h2>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>DESCRIPTION</th>
        </tr>
        <?php foreach($categories as $c){ ?>
            <tr>
                <td><?php echo $c["id"];?></td>
                <td><?php echo $c["name"];?></td>
                <td><?php echo $c["description"];?></td>
                <td>
                    <a href="modif_cat.php?id=<?php echo $c['id']; ?>">Modifier</a>
                    <a href="supp_cat.php?id=<?php echo $c['id']; ?>">Supprimer</a>
                </td>
            </tr>
            <?php } ?>
    </table>
</body>
</html>
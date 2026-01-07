<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
form {
    width: 400px;
    margin: 40px auto;
    padding: 15px 10px;
    border-radius: 10px;
    background-color: #F5F7FA; 
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
h2 {
    text-align: center;
    color: #34495E; 
    margin-bottom: 25px;
    font-size: 26px;
    letter-spacing: 1px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #2C3E50; 
}


textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 10px;
    border: 1px solid #CBD5E0; 
    border-radius: 6px;
    font-size: 15px;
    box-sizing: border-box;
    transition: all 0.2s ease-in-out;
}
input:focus,
select:focus,
textarea:focus {
    box-shadow: 0 0 5px rgba(93, 173, 226, 0.3);
    outline: none;
}
button {
    width: 100%;
    padding: 12px;
    background-color: #5DADE2; 
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.2s ease-in-out;
}
button:hover {
    background-color: #3498DB; 
}
.message {
    text-align: center;
    margin-bottom: 15px;
    color: #E74C3C; 
    font-weight: 500;
}
</style>
</head> 
<body>
    <h2>AJOUT PRODUIT</h2>
    <form action="produit..php" method="POST">
        <label for="nom">Nom:</label>
        <input type="text" id="name" name="name" required><br><br>
         <label for="description">Description:</label>
        <textarea id="description" name="description" rows="4" required></textarea>
        <label for="libelle">libelle:</label>
        <input type="text" id="libelle" name="libelle" required><br><br>
        <label for="prix">Prix:</label>
        <input type="number" id="prix" name="prix" required><br><br>
        <label for="quantite">Quantité:</label>
        <input type="number" id="quantite" name="quantite" required><br><br>
        <label for="category_id">Category ID:</label>
        <input type="number" id="category_id" name="category_id" required><br><br>

       <button type="submit" name="ajouter" value="Ajouter Produit">Ajouter Produit</button>
</form>

</body>
</html>
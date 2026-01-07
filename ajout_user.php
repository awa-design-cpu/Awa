<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!DOCTYPE html>
<html>
<head>
    <title>Ajout d'utilisateur</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #F3E5F5; 
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 50px 20px;
}
h2 {
    text-align: center; 
    color: #6A1B9A; 
    background-color: #F3E5F5; 
    padding: 12px 15px; 
    border-radius: 10px;
    font-size: 26px; 
    margin-bottom: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
form {
    width: 350px; 
    background-color: white;
    padding: 10px; 
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
}
form label {
    font-weight: bold;
    margin-bottom: 1px;
    font-size: 14px; 
    color: #4A148C; 
}
form input, form select {
    padding: 8px 10px; 
    margin-bottom: 5px; 
    border-radius: 6px;
    border: 2px solid #7B1FA2; 
    font-size: 14px; 
    outline: none;
    transition: all 0.3s;
}
form input:focus, form select:focus {
    border-color: #D500F9; 
    box-shadow: 0 0 8px rgba(213,0,249,0.4);
}
form button {
    padding: 10px; 
    font-size: 15px; 
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    color: white;
    background: linear-gradient(90deg, #FF6FD8, #FF8A65);
    transition: all 0.3s;
}


form button:hover {
    transform: scale(1.03); 
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
@media (max-width: 500px) {
    form {
        width: 90%;
        padding: 20px;
    }
    h2 {
        font-size: 22px;
    }
}
</style>
</head>
<body>
    <h2>AJOUT D'UTILISATEUR</h2>
    <form action="user.php" method="post">
        <label for="username">username:</label>
        <input type="text" id="username" name="username" required><br><br>

        <label for="email">email:</label>
        <input type="text" id="email" name="email" required><br><br>

        <label for="password">password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="role">role:</label>
        <input type="text" id="role" name="role" required><br><br>
       
        <button type="submit" name="ajouter" value="Ajouter Produit">Ajouter Produit</button>
</form>

</body>
</html>
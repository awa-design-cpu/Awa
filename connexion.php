
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

<form action="tabbord_admin.php" method="post">
    <label>NOM</label>
    <input type="text" name="username" required><br><br>
    <label>EMAIL</label>
    <input type="email" name="email" required><br><br>
    <label>MOT DE PASSE</label>
    <input type="password" name="password" required><br><br>
    <label>RÔLE</label>
    <select name="role" required>
        <option value="standard">admin</option>
        <option value="administrateur">Standard</option>
    </select><br><br>

   <button type="submit" name="ajouter">ajouter</button>
</form>
<br><br>

</body>
</html>

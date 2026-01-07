<?php
session_start();
$erreur = "";
$success = "";  

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        empty($_POST['nom']) ||
        empty($_POST['email']) ||
        empty($_POST['password']) ||
        empty($_POST['role'])
    ) {
        $erreur = "Tous les champs sont obligatoires";
    } else {

        $nom = htmlspecialchars(trim($_POST['nom']));
        $email = htmlspecialchars(trim($_POST['email']));
        $role = $_POST['role'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
         
        $_SESSION['nom'] = $nom;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;

        $success = "Inscription réussie ✔️";
        header("location: interface_publique.php");
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #fff;
            width: 380px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }

        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Inscription</h2>

    <?php if ($erreur): ?>
        <p class="error"><?= $erreur ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST" id="formInscription">
        <input type="text" name="nom" placeholder="Nom complet" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>

        <select name="role" required>
            <option value="">-- Choisir un rôle --</option>
            <option value="standard">Standard</option>
            <option value="administrateur">Administrateur</option>
        </select>

        <button type="submit" id="btn">S'inscrire</button>
    </form>
</div>

</body>
</html>
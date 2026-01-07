<?php
function openConnexion()
{
    try {
        $user = "root";
        $pass = "";
        $serveur = "localhost";
        $bd = "projet";

        $pdo = new PDO(
            "mysql:host=$serveur;dbname=$bd;charset=utf8",
            $user,
            $pass
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        return $pdo;
    } catch (Throwable $th) {
        echo "Erreur de connexion";
        return false;
    }
}
?>
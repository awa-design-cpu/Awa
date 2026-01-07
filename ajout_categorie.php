<!DOCTYPE html>
<html>
<head>
    <title>Ajouter une catégorie</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align:center; background-color:#6A1B9A; color:white; padding:10px; }
        form {
            width:400px;
            margin:auto;
            padding:20px;
            border:1px solid #ccc;
            border-radius:8px;
        }
        label { display:block; margin-top:10px; }
        input, textarea { width:100%; padding:5px; margin-top:5px; }
        button {
            margin-top:15px;
            background-color:#6A1B9A;
            color:white;
            padding:10px;
            border:none;
            cursor:pointer;
            width:100%;
        }
    </style>
</head>
<body>

<h2>Ajouter une catégorie</h2>

<form action="categorie.php" method="post">

    <label>NAME :</label>
    <input type="text" name="name" required >

    <label>DESCRIPTION :</label>
    <textarea name="description" required ></textarea>

    <button type="submit" name="ajouter">Ajouter Catégorie</button>
</form>

</body>
</html>
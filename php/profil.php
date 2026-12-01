<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Profil</h1>
    <?php
        
    ?>

    <form action="traitement.php" method="POST">
        <label for="nom">Nom:</label>
        <input type="text" name="nom">
        <label for="email">Email:</label>
        <input type="email" name="email">
        <button type="submit">Envoyer</button>
    </form>

</body>
</html>
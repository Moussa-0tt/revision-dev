<?php
session_start();   // TOUJOURS en premier

// Si le formulaire a été envoyé :
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        $nom = $_POST['nom'] ?? '';
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        // Vérification (pour l'instant, codée en dur — plus tard en base de données)
        if ($nom === 'orochi' && $motDePasse === 'secret') {
            $_SESSION['utilisateur'] = $nom;
            echo "<p>✅ Bienvenue, $nom !</p>";
        } else {
            echo "<p>❌ Identifiants incorrects.</p>";
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- Le formulaire (toujours affiché) -->
    <form action="login.php" method="POST">
        <label>Nom : <input type="text" name="nom"></label><br>
        <label>Mot de passe : <input type="password" name="mot_de_passe"></label><br>
        <button type="submit">Se connecter</button>
    </form>

</body>
</html>
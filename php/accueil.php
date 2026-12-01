<?php
session_start();

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

// Si personne n'est connecté, on renvoie vers login.php
if (!isset($_SESSION['utilisateur'])) {
    header('Location: login.php');
    exit;   // toujours exit après un header('Location')
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Accueil</title></head>
<body>
    <h1>Bonjour, <?php echo $_SESSION['utilisateur']; ?> !</h1>
    <p>Tu es connecté. 🎉</p>
    <form method="post">
        <button type="submit" name="logout">Se déconnecter</button>
    </form>
</body>
</html>
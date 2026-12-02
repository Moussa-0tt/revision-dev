<?php
session_start();

// 1. Connexion à la base
$pdo = new PDO('sqlite:revision.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    // 2. Chercher l'utilisateur dans la base
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom = :nom");
    $stmt->execute([':nom' => $nom]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3. Vérifier : l'utilisateur existe ET le mot de passe correspond
    if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        $_SESSION['utilisateur'] = $utilisateur['nom'];
        echo "<p>✅ Bienvenue, " . htmlspecialchars($utilisateur['nom']) . " !</p>";
    } else {
        echo "<p>❌ Identifiants incorrects.</p>";
    }
}
// Si l'utilisateur est déjà connecté, on le redirige vers accueil.php
if (isset($_SESSION['utilisateur'])) {
    header('Location: accueil.php');
    exit;   // toujours exit après un header('Location')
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
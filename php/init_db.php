<?php
/**
 * init_db.php — Amorçage de la base de données
 *
 * À exécuter UNE SEULE FOIS pour créer la table et insérer
 * un utilisateur de test (avec mot de passe haché).
 *
 * Usage : php init_db.php
 */

// 1. Connexion à SQLite (crée le fichier s'il n'existe pas)
$pdo = new PDO('sqlite:revision.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 2. Créer la table si elle n'existe pas déjà
$pdo->exec("CREATE TABLE IF NOT EXISTS utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT UNIQUE NOT NULL,
    mot_de_passe TEXT NOT NULL
)");

// 3. Insérer un utilisateur de test (orochi / secret)
$nom = 'orochi';
$motDePasse = 'secret';

// On HACHE le mot de passe : on ne stocke JAMAIS le texte en clair
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT OR IGNORE INTO utilisateurs (nom, mot_de_passe) VALUES (:nom, :mdp)");
$stmt->execute([':nom' => $nom, ':mdp' => $hash]);

echo "✅ Utilisateur '$nom' inséré (ou déjà présent).\n";
echo "Hash stocké : $hash\n";
echo "Nombre d'utilisateurs : " . $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn() . "\n";
